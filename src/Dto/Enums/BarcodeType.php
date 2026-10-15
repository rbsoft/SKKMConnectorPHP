<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Enums;

/**
 * Тип штрихкода для печати в документе:
 *
 * - QR — QR-код
 * - EAN13 — EAN-13
 * - EAN8 — EAN-8
 * - CODE39 — Code 39
 * - CODE93 — Code 93
 * - CODE128 — Code 128
 * - UPCA — UPC-A
 * - UPCE — UPC-E
 * - ITF — Interleaved 2 of 5
 * - CODABAR — Codabar
 * - PDF417 — PDF417
 * - CODE32 — Code 32
 */
enum BarcodeType: int
{
    /** QR-код. */
    case QR = 0;

    /** EAN-13. */
    case EAN13 = 1;

    /** EAN-8. */
    case EAN8 = 2;

    /** Code 39. */
    case CODE39 = 3;

    /** Code 93. */
    case CODE93 = 4;

    /** Code 128. */
    case CODE128 = 5;

    /** UPC-A. */
    case UPCA = 6;

    /** UPC-E. */
    case UPCE = 7;

    /** ITF */
    case ITF = 8;

    /** Codabar. */
    case CODABAR = 9;

    /** PDF417. */
    case PDF417 = 10;

    /** Code 32. */
    case CODE32 = 11;
}
