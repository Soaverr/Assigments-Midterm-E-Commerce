<?php

namespace App\Services\Khqr;

/**
 * NBC KHQR / Bakong EMV QR encoder (Individual / Dynamic).
 * @see https://bakong.nbc.gov.kh/download/KHQR/integration/KHQRSDK.zip
 */
class KhqrEncoder
{
    private const MCC = '5999';

    private const COUNTRY = 'KH';

    /** Default dynamic QR lifetime (seconds). Bakong SDK default is 300s. */
    private const DEFAULT_EXPIRATION_SECONDS = 3600;

    /**
     * Dynamic KHQR for a personal Bakong account (@bkrt, @aba, etc.).
     * Tag 29 sub-tag 00 = Bakong account ID only (no kh.gov.nbc.bakong wrapper).
     * Tag 99 requires creation + expiration timestamps (13-digit ms) for dynamic QR.
     */
    public static function generateDynamic(
        string $bakongAccountId,
        string $merchantName,
        string $merchantCity,
        string $currency,
        float $amount,
        ?string $billNumber = null,
        ?string $mobileNumber = null,
        ?int $expirationSeconds = null,
        ?int $createdTimestampMs = null,
        ?int $expirationTimestampMs = null,
    ): string {
        $merchantName = mb_substr($merchantName, 0, 25);
        $merchantCity = mb_substr($merchantCity, 0, 15);
        $currencyCode = strtoupper($currency) === 'KHR' ? '116' : '840';
        $amountString = self::formatAmount($amount, $currencyCode);

        $accountInfo = self::tlv('00', $bakongAccountId);

        $payload = self::tlv('00', '01');
        $payload .= self::tlv('01', '12');
        $payload .= self::tlv('29', $accountInfo);
        $payload .= self::tlv('52', self::MCC);
        $payload .= self::tlv('53', $currencyCode);
        $payload .= self::tlv('54', $amountString);
        $payload .= self::tlv('58', self::COUNTRY);
        $payload .= self::tlv('59', $merchantName);
        $payload .= self::tlv('60', $merchantCity);

        $additional = '';
        if ($billNumber) {
            $additional .= self::tlv('01', mb_substr($billNumber, 0, 25));
        }
        if ($mobileNumber) {
            $additional .= self::tlv('02', mb_substr(preg_replace('/\D/', '', $mobileNumber), 0, 25));
        }
        if ($additional !== '') {
            $payload .= self::tlv('62', $additional);
        }

        $createdMs = $createdTimestampMs ?? (int) (microtime(true) * 1000);
        $lifetimeSeconds = $expirationSeconds ?? self::DEFAULT_EXPIRATION_SECONDS;
        $expiresMs = $expirationTimestampMs ?? ($createdMs + ($lifetimeSeconds * 1000));

        $timestampBlock = self::tlv('00', (string) $createdMs);
        $timestampBlock .= self::tlv('01', (string) $expiresMs);
        $payload .= self::tlv('99', $timestampBlock);

        $payload .= '6304';

        return $payload.self::crc16($payload);
    }

    public static function verify(string $khqr): bool
    {
        if (strlen($khqr) < 8 || ! str_starts_with($khqr, '000201')) {
            return false;
        }

        $providedCrc = strtoupper(substr($khqr, -4));
        $data = substr($khqr, 0, -4);

        if (! str_ends_with($data, '6304')) {
            return false;
        }

        return self::crc16($data) === $providedCrc;
    }

    private static function tlv(string $tag, string $value): string
    {
        $length = strlen($value);

        return $tag.str_pad((string) $length, 2, '0', STR_PAD_LEFT).$value;
    }

    private static function formatAmount(float $amount, string $currencyCode): string
    {
        if ($currencyCode === '116') {
            if (fmod($amount, 1.0) !== 0.0) {
                throw new \InvalidArgumentException('KHR amounts must be whole numbers.');
            }

            return (string) (int) round($amount);
        }

        $parts = explode('.', rtrim(rtrim(number_format($amount, 4, '.', ''), '0'), '.'));

        if (count($parts) === 2) {
            return number_format($amount, 2, '.', '');
        }

        return (string) (int) round($amount);
    }

    private static function crc16(string $data): string
    {
        $crc = 0xFFFF;
        $length = strlen($data);

        for ($i = 0; $i < $length; $i++) {
            $crc ^= ord($data[$i]) << 8;
            for ($j = 0; $j < 8; $j++) {
                if (($crc & 0x8000) !== 0) {
                    $crc = (($crc << 1) ^ 0x1021) & 0xFFFF;
                } else {
                    $crc = ($crc << 1) & 0xFFFF;
                }
            }
        }

        return strtoupper(str_pad(dechex($crc), 4, '0', STR_PAD_LEFT));
    }
}
