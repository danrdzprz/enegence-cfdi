<?php

declare(strict_types=1);

function cdfiCatalogValues(string $type): array
{
    $xsdPath = __DIR__ . '/XSDs/catCFDI.xsd';

    if (!is_file($xsdPath)) {
        throw new RuntimeException('No se encontró el catálogo XSD: ' . $xsdPath);
    }

    $content = file_get_contents($xsdPath);

    if ($content === false) {
        throw new RuntimeException('No se pudo leer el catálogo XSD.');
    }

    $normalized = preg_replace('/\s+/', ' ', $content);

    preg_match(
        '/<xs:simpleType\s+name="c_' . preg_quote($type, '/') . '">.*?<xs:restriction\s+base="xs:string">(.*?)<\/xs:restriction>\s*<\/xs:simpleType>/is',
        $normalized,
        $matches
    );

    if (!isset($matches[1])) {
        return [];
    }

    preg_match_all('/<xs:enumeration\s+value="([^"]+)"\s*\/?>/i', $matches[1], $enumMatches);

    return array_values(array_unique($enumMatches[1]));
}

function renderCatalogOptions(array $values, ?string $selectedValue = null, bool $includeEmpty = false, string $emptyLabel = 'Seleccione...'): string
{
    $html = [];

    if ($includeEmpty) {
        $html[] = '<option value="">'.htmlspecialchars($emptyLabel, ENT_QUOTES, 'UTF-8').'</option>';
    }

    foreach ($values as $value) {
        $value = (string) $value;
        $isSelected = $selectedValue !== null && $selectedValue === $value;

        $html[] = sprintf(
            '<option value="%s"%s>%s</option>',
            htmlspecialchars($value, ENT_QUOTES, 'UTF-8'),
            $isSelected ? ' selected' : '',
            htmlspecialchars($value, ENT_QUOTES, 'UTF-8')
        );
    }

    return implode(PHP_EOL, $html);
}
