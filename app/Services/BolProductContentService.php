<?php

namespace App\Services;

/**
 * DGM-322 — Bol's own Catalog Product Content API + Product Assets API, replacing the
 * discontinuing Shopping Scraper as EAC's source for new-product prefill data.
 *
 * Confirmed via live test calls (2026-12-07) against real EANs, both DGM-owned and not:
 * - Catalog Content works for ANY EAN on bol.com's catalog, not just DGM's own offers.
 * - Title and description are NOT dedicated response fields — they are entries inside the
 *   generic `attributes` array, with id "Title" and id "Description" respectively. Confirmed
 *   present on both tested EANs, but the response schema doesn't mark any individual attribute
 *   as guaranteed-present, so callers must still handle a missing Title/Description gracefully.
 * - Packaging-dimension attributes use exact (non-prefixed) ids `Width`/`Height`/`Length`/`Weight`
 *   (units unece.unit.MMT / unece.unit.GRM) — confirmed distinct from category-specific
 *   `Product Width`/`Product Height`/`Product Length` attributes (unece.unit.CMT), which can
 *   appear on the same product with very different values. Matching must be on the exact id,
 *   never a substring/contains check, or the wrong (product, not packaging) dimension gets used.
 *
 * Reuses BolAuthService exactly like BolOfferImportService does — no second OAuth implementation.
 */
class BolProductContentService
{
    private const ACCEPT_HEADER = 'application/vnd.retailer.v10+json';

    public function __construct(
        private BolAuthService $bolAuth,
    ) {
    }

    /**
     * GET /retailer/content/catalog-products/{ean} — attributes, GPC classification, brand/party
     * info. Returns null on any error (not found, auth failure, etc.) rather than throwing, so
     * callers can fall back to manual entry exactly like the old scraper's 404 path did.
     */
    public function getCatalogContent(string $ean): ?array
    {
        $response = $this->bolAuth->makeApiRequest(
            'GET',
            "/retailer/content/catalog-products/{$ean}",
            [],
            3,
            self::ACCEPT_HEADER
        );

        if (isset($response['error']) || !isset($response['attributes'])) {
            return null;
        }

        return $response;
    }

    /**
     * GET /retailer/products/{ean}/assets — image list, PRIMARY first then ADDITIONAL (sorted by
     * `order`). Returns an empty array (not null) on any error, so callers can treat "no images"
     * and "lookup failed" the same way: proceed without a cover image, same as today's behaviour
     * when the scraper had no thumbnail.
     *
     * @return array<int, array{usage: string, order: int, url: string}> one entry per image,
     *   using the "medium" size variant's URL (falls back to "small" if medium is absent).
     */
    public function getImages(string $ean): array
    {
        $response = $this->bolAuth->makeApiRequest(
            'GET',
            "/retailer/products/{$ean}/assets",
            [],
            3,
            self::ACCEPT_HEADER
        );

        if (isset($response['error']) || empty($response['assets'])) {
            return [];
        }

        $images = [];
        foreach ($response['assets'] as $asset) {
            $variants = $asset['variants'] ?? [];
            $url = $this->pickVariantUrl($variants);
            if ($url === null) {
                continue;
            }

            $images[] = [
                'usage' => $asset['usage'] ?? 'ADDITIONAL',
                'order' => $asset['order'] ?? 0,
                'url' => $url,
            ];
        }

        usort($images, fn (array $a, array $b) => $a['order'] <=> $b['order']);

        return $images;
    }

    /**
     * Pulls a single attribute's first value by exact id match (never substring/contains — see
     * class docblock on Width/Height/Length vs Product Width/Product Height/Product Length).
     * Returns null if the attribute is absent, exactly as it can legitimately be for any EAN.
     */
    public function getAttributeValue(array $catalogContent, string $attributeId): ?string
    {
        foreach ($catalogContent['attributes'] ?? [] as $attribute) {
            if (($attribute['id'] ?? null) === $attributeId) {
                return $attribute['values'][0]['value'] ?? null;
            }
        }

        return null;
    }

    /**
     * Brand/manufacturer name — first party with role BRAND, mirroring the scraper's
     * `brand`/`manufacturer` field. Returns null if no brand party is present.
     */
    public function getBrand(array $catalogContent): ?string
    {
        foreach ($catalogContent['parties'] ?? [] as $party) {
            if (($party['role'] ?? null) === 'BRAND') {
                return $party['name'] ?? null;
            }
        }

        return null;
    }

    /**
     * A packaging length attribute (Width/Height/Length), converted to centimetres.
     *
     * CONFIRMED BY REAL TEST DATA (2026-12-07): do not assume a fixed unit. One tested EAN
     * returned these in unece.unit.MMT (millimetres), matching the Bol data-model's documented
     * default — but weight (see getPackagingWeightKg) came back in two DIFFERENT units across the
     * two test EANs (GRM vs KGM) despite both being the same "Weight" attribute id, so the unit
     * must always be read from `unitId` and converted accordingly, never hardcoded. Applying the
     * same caution here even though both test EANs happened to agree on MMT for length attributes.
     * Unknown/unexpected unit ids are returned as-is (unconverted) rather than silently guessed.
     */
    public function getPackagingLengthCm(array $catalogContent, string $attributeId): ?float
    {
        $raw = $this->getAttributeRaw($catalogContent, $attributeId);
        if ($raw === null) {
            return null;
        }

        $value = (float) $raw['value'];

        return match ($raw['unitId'] ?? null) {
            'unece.unit.MMT' => $value / 10,
            'unece.unit.CMT' => $value,
            'unece.unit.MTR' => $value * 100,
            default => $value, // unexpected unit — return raw rather than guess a conversion
        };
    }

    /**
     * Packaging weight, converted to kilograms. See getPackagingLengthCm's docblock — unit
     * genuinely varies per EAN (confirmed: GRM on one test EAN, KGM on another), always read
     * `unitId`, never assume grams.
     */
    public function getPackagingWeightKg(array $catalogContent): ?float
    {
        $raw = $this->getAttributeRaw($catalogContent, 'Weight');
        if ($raw === null) {
            return null;
        }

        $value = (float) $raw['value'];

        return match ($raw['unitId'] ?? null) {
            'unece.unit.GRM' => $value / 1000,
            'unece.unit.KGM' => $value,
            default => $value, // unexpected unit — return raw rather than guess a conversion
        };
    }

    /**
     * @return array{value: string, unitId: ?string}|null
     */
    private function getAttributeRaw(array $catalogContent, string $attributeId): ?array
    {
        foreach ($catalogContent['attributes'] ?? [] as $attribute) {
            if (($attribute['id'] ?? null) === $attributeId) {
                $first = $attribute['values'][0] ?? null;
                if ($first === null || !isset($first['value'])) {
                    return null;
                }

                return ['value' => $first['value'], 'unitId' => $first['unitId'] ?? null];
            }
        }

        return null;
    }

    /**
     * GET /retailer/products/{ean}/price-star-boundaries — Bol's own competitive-pricing
     * reference thresholds for this EAN, keyed purely by EAN (works for any product, same as
     * Catalog Content/Assets — unlike the Offer API, which only shows DGM's own already-existing
     * offers and is useless for a brand-new product DGM doesn't sell yet).
     *
     * This replaces the scraper's old `/offers` call, which returned bol.com's own competitor
     * price as a reference for staff setting a new price. Semantics of "level" aren't fully
     * documented (not worth over-interpreting for a field staff reviews/edits before saving
     * anyway) — returns the full boundary list sorted by level so the caller/UI can show a range
     * rather than silently pick one specific number as if it were authoritative.
     *
     * @return array<int, array{level: int, boundaryPrice: float}> empty array if none available
     *   (e.g. a brand-new EAN Bol has no pricing history for) or on any error.
     */
    public function getPriceStarBoundaries(string $ean): array
    {
        $response = $this->bolAuth->makeApiRequest(
            'GET',
            "/retailer/products/{$ean}/price-star-boundaries",
            [],
            3,
            self::ACCEPT_HEADER
        );

        if (isset($response['error']) || empty($response['priceStarBoundaryLevels'])) {
            return [];
        }

        $levels = $response['priceStarBoundaryLevels'];
        usort($levels, fn (array $a, array $b) => $a['level'] <=> $b['level']);

        return $levels;
    }

    private function pickVariantUrl(array $variants): ?string
    {
        foreach ($variants as $variant) {
            if (($variant['size'] ?? null) === 'medium') {
                return $variant['url'] ?? null;
            }
        }

        foreach ($variants as $variant) {
            if (($variant['size'] ?? null) === 'small') {
                return $variant['url'] ?? null;
            }
        }

        return null;
    }
}
