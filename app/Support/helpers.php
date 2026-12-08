<?php
function contrastColor(string $hexColor): string
{
    $hexColor = ltrim($hexColor, '#');

    $rgb = [
        hexdec(substr($hexColor, 0, 2)),
        hexdec(substr($hexColor, 2, 2)),
        hexdec(substr($hexColor, 4, 2)),
    ];

    $rgb = array_map(function ($value) {
        $value /= 255;

        return $value <= 0.04045
            ? $value / 12.92
            : (($value + 0.055) / 1.055) ** 2.4;
    }, $rgb);

    $luminance = 0.2126 * $rgb[0]
               + 0.7152 * $rgb[1]
               + 0.0722 * $rgb[2];

    $contrastBlack = ($luminance + 0.05) / 0.05;
    $contrastWhite = 1.05 / ($luminance + 0.05);

    return $contrastBlack >= $contrastWhite
        ? '#000000'
        : '#FFFFFF';
}
?>