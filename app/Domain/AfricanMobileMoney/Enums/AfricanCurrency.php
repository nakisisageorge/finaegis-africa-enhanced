<?php

declare(strict_types=1);

namespace App\Domain\AfricanMobileMoney\Enums;

/**
 * African currencies (ISO 4217).
 *
 * 23 African currencies with their symbols, precision, and metadata.
 */
enum AfricanCurrency: string
{
    // West Africa
    case NGN = 'NGN'; // Nigerian Naira
    case GHS = 'GHS'; // Ghanaian Cedi
    case XOF = 'XOF'; // West African CFA Franc (Benin, Burkina Faso, Guinea-Bissau, Ivory Coast, Mali, Niger, Senegal, Togo)
    case GNF = 'GNF'; // Guinean Franc
    case SLL = 'SLL'; // Sierra Leonean Leone
    case LRD = 'LRD'; // Liberian Dollar
    case GMD = 'GMD'; // Gambian Dalasi
    case CVE = 'CVE'; // Cape Verdean Escudo
    case STN = 'STN'; // São Tomé and Príncipe Dobra

    // East Africa
    case KES = 'KES'; // Kenyan Shilling
    case UGX = 'UGX'; // Ugandan Shilling
    case TZS = 'TZS'; // Tanzanian Shilling
    case RWF = 'RWF'; // Rwandan Franc
    case BIF = 'BIF'; // Burundian Franc
    case DJF = 'DJF'; // Djiboutian Franc
    case ERN = 'ERN'; // Eritrean Nakfa
    case ETB = 'ETB'; // Ethiopian Birr
    case KMF = 'KMF'; // Comorian Franc
    case SOS = 'SOS'; // Somali Shilling
    case SSP = 'SSP'; // South Sudanese Pound
    case SDG = 'SDG'; // Sudanese Pound

    // Central Africa
    case XAF = 'XAF'; // Central African CFA Franc (Cameroon, CAR, Chad, Congo, Equatorial Guinea, Gabon)
    case CDF = 'CDF'; // Congolese Franc
    case AOA = 'AOA'; // Angolan Kwanza

    // Southern Africa
    case ZAR = 'ZAR'; // South African Rand
    case BWP = 'BWP'; // Botswana Pula
    case NAD = 'NAD'; // Namibian Dollar
    case LSL = 'LSL'; // Lesotho Loti
    case SZL = 'SZL'; // Swazi Lilangeni
    case ZMW = 'ZMW'; // Zambian Kwacha
    case MWK = 'MWK'; // Malawian Kwacha
    case MZN = 'MZN'; // Mozambican Metical
    case MUR = 'MUR'; // Mauritian Rupee
    case SCR = 'SCR'; // Seychellois Rupee
    case ZWL = 'ZWL'; // Zimbabwean Dollar (ZiG)

    // North Africa
    case EGP = 'EGP'; // Egyptian Pound
    case LYD = 'LYD'; // Libyan Dinar
    case TND = 'TND'; // Tunisian Dinar
    case DZD = 'DZD'; // Algerian Dinar
    case MAD = 'MAD'; // Moroccan Dirham
    case MRU = 'MRU'; // Mauritanian Ouguiya

    public function name(): string
    {
        return match ($this) {
            self::NGN => 'Nigerian Naira',
            self::GHS => 'Ghanaian Cedi',
            self::XOF => 'West African CFA Franc',
            self::GNF => 'Guinean Franc',
            self::SLL => 'Sierra Leonean Leone',
            self::LRD => 'Liberian Dollar',
            self::GMD => 'Gambian Dalasi',
            self::CVE => 'Cape Verdean Escudo',
            self::STN => 'São Tomé and Príncipe Dobra',
            self::KES => 'Kenyan Shilling',
            self::UGX => 'Ugandan Shilling',
            self::TZS => 'Tanzanian Shilling',
            self::RWF => 'Rwandan Franc',
            self::BIF => 'Burundian Franc',
            self::DJF => 'Djiboutian Franc',
            self::ERN => 'Eritrean Nakfa',
            self::ETB => 'Ethiopian Birr',
            self::KMF => 'Comorian Franc',
            self::SOS => 'Somali Shilling',
            self::SSP => 'South Sudanese Pound',
            self::SDG => 'Sudanese Pound',
            self::XAF => 'Central African CFA Franc',
            self::CDF => 'Congolese Franc',
            self::AOA => 'Angolan Kwanza',
            self::ZAR => 'South African Rand',
            self::BWP => 'Botswana Pula',
            self::NAD => 'Namibian Dollar',
            self::LSL => 'Lesotho Loti',
            self::SZL => 'Swazi Lilangeni',
            self::ZMW => 'Zambian Kwacha',
            self::MWK => 'Malawian Kwacha',
            self::MZN => 'Mozambican Metical',
            self::MUR => 'Mauritian Rupee',
            self::SCR => 'Seychellois Rupee',
            self::ZWL => 'Zimbabwean Dollar (ZiG)',
            self::EGP => 'Egyptian Pound',
            self::LYD => 'Libyan Dinar',
            self::TND => 'Tunisian Dinar',
            self::DZD => 'Algerian Dinar',
            self::MAD => 'Moroccan Dirham',
            self::MRU => 'Mauritanian Ouguiya',
        };
    }

    public function symbol(): string
    {
        return match ($this) {
            self::NGN => '₦',
            self::GHS => '₵',
            self::XOF => 'CFA',
            self::GNF => 'FG',
            self::SLL => 'Le',
            self::LRD => '$',
            self::GMD => 'D',
            self::CVE => '$',
            self::STN => 'Db',
            self::KES => 'KSh',
            self::UGX => 'USh',
            self::TZS => 'TSh',
            self::RWF => 'RF',
            self::BIF => 'FBu',
            self::DJF => 'Fdj',
            self::ERN => 'Nfk',
            self::ETB => 'Br',
            self::KMF => 'CF',
            self::SOS => 'Sh',
            self::SSP => '£',
            self::SDG => '£',
            self::XAF => 'FCFA',
            self::CDF => 'FC',
            self::AOA => 'Kz',
            self::ZAR => 'R',
            self::BWP => 'P',
            self::NAD => '$',
            self::LSL => 'L',
            self::SZL => 'E',
            self::ZMW => 'ZK',
            self::MWK => 'MK',
            self::MZN => 'MT',
            self::MUR => '₨',
            self::SCR => '₨',
            self::ZWL => 'Z$',
            self::EGP => '£',
            self::LYD => 'LD',
            self::TND => 'DT',
            self::DZD => 'DA',
            self::MAD => 'DH',
            self::MRU => 'UM',
        };
    }

    public function precision(): int
    {
        return match ($this) {
            // 0 decimal places
            self::XOF, self::XAF, self::GNF, self::SLL, self::BIF, self::DJF,
            self::KMF, self::SOS, self::CDF, self::AOA, self::RWF, self::BIF,
            self::SSP, self::SDG, self::ZWL, self::LYD, self::TND, self::DZD,
            self::MAD, self::MRU, self::STN, self::CVE, self::ERN, self::DJF,
            self::KMF, self::MGA, self::BIF, self::SOS => 0,

            // 2 decimal places (most common)
            self::NGN, self::GHS, self::KES, self::UGX, self::TZS, self::LRD,
            self::GMD, self::ETB, self::ZAR, self::BWP, self::NAD, self::LSL,
            self::SZL, self::ZMW, self::MWK, self::MZN, self::MUR, self::SCR,
            self::EGP, self::MUR, self::SCR => 2,

            // 3 decimal places
            self::TND, self::LYD, self::BHD, self::KWD, self::JOD => 3,

            default => 2,
        };
    }

    public function countries(): array
    {
        return match ($this) {
            self::NGN => ['NG'],
            self::GHS => ['GH'],
            self::XOF => ['BJ', 'BF', 'CI', 'GW', 'ML', 'NE', 'SN', 'TG'],
            self::GNF => ['GN'],
            self::SLL => ['SL'],
            self::LRD => ['LR'],
            self::GMD => ['GM'],
            self::CVE => ['CV'],
            self::STN => ['ST'],
            self::KES => ['KE'],
            self::UGX => ['UG'],
            self::TZS => ['TZ'],
            self::RWF => ['RW'],
            self::BIF => ['BI'],
            self::DJF => ['DJ'],
            self::ERN => ['ER'],
            self::ETB => ['ET'],
            self::KMF => ['KM'],
            self::SOS => ['SO'],
            self::SSP => ['SS'],
            self::SDG => ['SD'],
            self::XAF => ['CM', 'CF', 'TD', 'CG', 'GQ', 'GA'],
            self::CDF => ['CD'],
            self::AOA => ['AO'],
            self::ZAR => ['ZA', 'NA', 'LS'], // Also used in Namibia, Lesotho
            self::BWP => ['BW'],
            self::NAD => ['NA'],
            self::LSL => ['LS'],
            self::SZL => ['SZ'],
            self::ZMW => ['ZM'],
            self::MWK => ['MW'],
            self::MZN => ['MZ'],
            self::MUR => ['MU'],
            self::SCR => ['SC'],
            self::ZWL => ['ZW'],
            self::EGP => ['EG'],
            self::LYD => ['LY'],
            self::TND => ['TN'],
            self::DZD => ['DZ'],
            self::MAD => ['MA', 'EH'], // Also Western Sahara
            self::MRU => ['MR'],
            default => [],
        };
    }

    public function isCfaFranc(): bool
    {
        return in_array($this, [self::XOF, self::XAF], true);
    }

    public function isPeggedToEuro(): bool
    {
        // CFA francs are pegged to EUR at fixed rate
        return $this->isCfaFranc();
    }

    public function euroRate(): ?float
    {
        return match ($this) {
            self::XOF, self::XAF => 655.957, // Fixed: 1 EUR = 655.957 CFA
            default => null,
        };
    }

    public function isActive(): bool
    {
        // All defined currencies are currently active
        return true;
    }

    /**
     * Get currency by country code.
     *
     * @return self|null
     */
    public static function fromCountryCode(string $countryCode): ?self
    {
        $countryCode = strtoupper($countryCode);

        foreach (self::cases() as $currency) {
            if (in_array($countryCode, $currency->countries(), true)) {
                return $currency;
            }
        }

        return null;
    }

    /**
     * @return array<string>
     */
    public static function values(): array
    {
        return array_map(fn (self $case) => $case->value, self::cases());
    }

    /**
     * @return array<string, string>
     */
    public static function labels(): array
    {
        $labels = [];
        foreach (self::cases() as $case) {
            $labels[$case->value] = $case->name();
        }
        return $labels;
    }
}