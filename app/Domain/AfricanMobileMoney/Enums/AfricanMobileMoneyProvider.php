<?php

declare(strict_types=1);

namespace App\Domain\AfricanMobileMoney\Enums;

/**
 * African mobile money providers.
 *
 * Covers 18+ major providers across 30+ African countries.
 * Each provider has specific API requirements, KYC flows, and transaction limits.
 */
enum AfricanMobileMoneyProvider: string
{
    // East Africa
    case MPESA_KENYA = 'mpesa_kenya';
    case MPESA_TANZANIA = 'mpesa_tanzania';
    case MPESA_GHANA = 'mpesa_ghana';
    case MPESA_DRC = 'mpesa_drc';
    case MPESA_EGYPT = 'mpesa_egypt';
    case MPESA_MOZAMBIQUE = 'mpesa_mozambique';
    case MPESA_LESOTHO = 'mpesa_lesotho';

    case MTN_MOMO_UGANDA = 'mtn_momo_uganda';
    case MTN_MOMO_GHANA = 'mtn_momo_ghana';
    case MTN_MOMO_IVORY_COAST = 'mtn_momo_ivory_coast';
    case MTN_MOMO_CAMEROON = 'mtn_momo_cameroon';
    case MTN_MOMO_RWANDA = 'mtn_momo_rwanda';
    case MTN_MOMO_SOUTH_AFRICA = 'mtn_momo_south_africa';
    case MTN_MOMO_NIGERIA = 'mtn_momo_nigeria';
    case MTN_MOMO_BENIN = 'mtn_momo_benin';
    case MTN_MOMO_CONGO = 'mtn_momo_congo';
    case MTN_MOMO_GUINEA = 'mtn_momo_guinea';
    case MTN_MOMO_LIBERIA = 'mtn_momo_liberia';
    case MTN_MOMO_SOUTH_SUDAN = 'mtn_momo_south_sudan';
    case MTN_MOMO_ESWATINI = 'mtn_momo_eswatini';

    case AIRTEL_KENYA = 'airtel_kenya';
    case AIRTEL_TANZANIA = 'airtel_tanzania';
    case AIRTEL_UGANDA = 'airtel_uganda';
    case AIRTEL_RWANDA = 'airtel_rwanda';
    case AIRTEL_MALAWI = 'airtel_malawi';
    case AIRTEL_ZAMBIA = 'airtel_zambia';
    case AIRTEL_NIGERIA = 'airtel_nigeria';
    case AIRTEL_GABON = 'airtel_gabon';
    case AIRTEL_CHAD = 'airtel_chad';
    case AIRTEL_CONGO = 'airtel_congo';
    case AIRTEL_DRC = 'airtel_drc';
    case AIRTEL_MADAGASCAR = 'airtel_madagascar';
    case AIRTEL_SEYCHELLES = 'airtel_seychelles';
    case AIRTEL_NIGER = 'airtel_niger';

    // West Africa
    case ORANGE_MONEY_SENEGAL = 'orange_money_senegal';
    case ORANGE_MONEY_IVORY_COAST = 'orange_money_ivory_coast';
    case ORANGE_MONEY_MALI = 'orange_money_mali';
    case ORANGE_MONEY_BURKINA_FASO = 'orange_money_burkina_faso';
    case ORANGE_MONEY_GUINEA = 'orange_money_guinea';
    case ORANGE_MONEY_SIERRA_LEONE = 'orange_money_sierra_leone';
    case ORANGE_MONEY_BOTSWANA = 'orange_money_botswana';
    case ORANGE_MONEY_CAMEROON = 'orange_money_cameroon';
    case ORANGE_MONEY_CENTRAL_AFRICAN_REPUBLIC = 'orange_money_central_african_republic';
    case ORANGE_MONEY_DRC = 'orange_money_drc';
    case ORANGE_MONEY_EQUATORIAL_GUINEA = 'orange_money_equatorial_guinea';
    case ORANGE_MONEY_GUINEA_BISSAU = 'orange_money_guinea_bissau';
    case ORANGE_MONEY_LIBERIA = 'orange_money_liberia';
    case ORANGE_MONEY_MADAGASCAR = 'orange_money_madagascar';
    case ORANGE_MONEY_MOROCCO = 'orange_money_morocco';
    case ORANGE_MONEY_TUNISIA = 'orange_money_tunisia';
    case ORANGE_MONEY_JORDAN = 'orange_money_jordan';

    case WAVE_SENEGAL = 'wave_senegal';
    case WAVE_IVORY_COAST = 'wave_ivory_coast';

    case ECOCASH_ZIMBABWE = 'ecocash_zimbabwe';

    case PAGA_NIGERIA = 'paga_nigeria';

    case OPAY_NIGERIA = 'opay_nigeria';
    case OPAY_EGYPT = 'opay_egypt';

    case FLUTTERWAVE_PAN_AFRICA = 'flutterwave_pan_africa';

    case CHIPPER_CASH_PAN_AFRICA = 'chipper_cash_pan_africa';

    case WORLDREMIT_GLOBAL_TO_AFRICA = 'worldremit_global_to_africa';

    case PAYSTACK_NIGERIA = 'paystack_nigeria';
    case PAYSTACK_GHANA = 'paystack_ghana';
    case PAYSTACK_SOUTH_AFRICA = 'paystack_south_africa';
    case PAYSTACK_KENYA = 'paystack_kenya';

    case VODACOM_MPESA_TANZANIA = 'vodacom_mpesa_tanzania';
    case VODACOM_MPESA_DRC = 'vodacom_mpesa_drc';
    case VODACOM_MPESA_MOZAMBIQUE = 'vodacom_mpesa_mozambique';
    case VODACOM_MPESA_LESOTHO = 'vodacom_mpesa_lesotho';

    case TIGO_PESA_TANZANIA = 'tigo_pesa_tanzania';
    case TIGO_PESA_RWANDA = 'tigo_pesa_rwanda';

    case HALOPESA_TANZANIA = 'halopesa_tanzania';

    case EAZZYPAY_KENYA = 'eazzy_pay_kenya';

    case MPAWA_TANZANIA = 'mpawa_tanzania';

    case MOKASH_UGANDA = 'mokash_uganda';

    public function label(): string
    {
        return match ($this) {
            // M-Pesa family
            self::MPESA_KENYA           => 'M-Pesa Kenya (Safaricom)',
            self::MPESA_TANZANIA        => 'M-Pesa Tanzania (Vodacom)',
            self::MPESA_GHANA           => 'M-Pesa Ghana (Vodafone)',
            self::MPESA_DRC             => 'M-Pesa DRC (Vodacom)',
            self::MPESA_EGYPT           => 'M-Pesa Egypt (Vodafone)',
            self::MPESA_MOZAMBIQUE      => 'M-Pesa Mozambique (Vodacom)',
            self::MPESA_LESOTHO         => 'M-Pesa Lesotho (Vodacom)',

            // MTN MoMo family
            self::MTN_MOMO_UGANDA       => 'MTN MoMo Uganda',
            self::MTN_MOMO_GHANA        => 'MTN MoMo Ghana',
            self::MTN_MOMO_IVORY_COAST  => 'MTN MoMo Ivory Coast',
            self::MTN_MOMO_CAMEROON     => 'MTN MoMo Cameroon',
            self::MTN_MOMO_RWANDA       => 'MTN MoMo Rwanda',
            self::MTN_MOMO_SOUTH_AFRICA => 'MTN MoMo South Africa',
            self::MTN_MOMO_NIGERIA      => 'MTN MoMo Nigeria',
            self::MTN_MOMO_BENIN        => 'MTN MoMo Benin',
            self::MTN_MOMO_CONGO        => 'MTN MoMo Congo',
            self::MTN_MOMO_GUINEA       => 'MTN MoMo Guinea',
            self::MTN_MOMO_LIBERIA      => 'MTN MoMo Liberia',
            self::MTN_MOMO_SOUTH_SUDAN  => 'MTN MoMo South Sudan',
            self::MTN_MOMO_ESWATINI     => 'MTN MoMo Eswatini',

            // Airtel Money family
            self::AIRTEL_KENYA          => 'Airtel Money Kenya',
            self::AIRTEL_TANZANIA       => 'Airtel Money Tanzania',
            self::AIRTEL_UGANDA         => 'Airtel Money Uganda',
            self::AIRTEL_RWANDA         => 'Airtel Money Rwanda',
            self::AIRTEL_MALAWI         => 'Airtel Money Malawi',
            self::AIRTEL_ZAMBIA         => 'Airtel Money Zambia',
            self::AIRTEL_NIGERIA        => 'Airtel Money Nigeria',
            self::AIRTEL_GABON          => 'Airtel Money Gabon',
            self::AIRTEL_CHAD           => 'Airtel Money Chad',
            self::AIRTEL_CONGO          => 'Airtel Money Congo',
            self::AIRTEL_DRC            => 'Airtel Money DRC',
            self::AIRTEL_MADAGASCAR     => 'Airtel Money Madagascar',
            self::AIRTEL_SEYCHELLES     => 'Airtel Money Seychelles',
            self::AIRTEL_NIGER          => 'Airtel Money Niger',

            // Orange Money family
            self::ORANGE_MONEY_SENEGAL                  => 'Orange Money Senegal',
            self::ORANGE_MONEY_IVORY_COAST              => 'Orange Money Ivory Coast',
            self::ORANGE_MONEY_MALI                     => 'Orange Money Mali',
            self::ORANGE_MONEY_BURKINA_FASO             => 'Orange Money Burkina Faso',
            self::ORANGE_MONEY_GUINEA                   => 'Orange Money Guinea',
            self::ORANGE_MONEY_SIERRA_LEONE             => 'Orange Money Sierra Leone',
            self::ORANGE_MONEY_BOTSWANA                 => 'Orange Money Botswana',
            self::ORANGE_MONEY_CAMEROON                 => 'Orange Money Cameroon',
            self::ORANGE_MONEY_CENTRAL_AFRICAN_REPUBLIC => 'Orange Money Central African Republic',
            self::ORANGE_MONEY_DRC                      => 'Orange Money DRC',
            self::ORANGE_MONEY_EQUATORIAL_GUINEA        => 'Orange Money Equatorial Guinea',
            self::ORANGE_MONEY_GUINEA_BISSAU            => 'Orange Money Guinea-Bissau',
            self::ORANGE_MONEY_LIBERIA                  => 'Orange Money Liberia',
            self::ORANGE_MONEY_MADAGASCAR               => 'Orange Money Madagascar',
            self::ORANGE_MONEY_MOROCCO                  => 'Orange Money Morocco',
            self::ORANGE_MONEY_TUNISIA                  => 'Orange Money Tunisia',
            self::ORANGE_MONEY_JORDAN                   => 'Orange Money Jordan',

            // Other providers
            self::WAVE_SENEGAL              => 'Wave Senegal',
            self::WAVE_IVORY_COAST          => 'Wave Ivory Coast',
            self::ECOCASH_ZIMBABWE          => 'EcoCash Zimbabwe',
            self::PAGA_NIGERIA              => 'Paga Nigeria',
            self::OPAY_NIGERIA              => 'OPay Nigeria',
            self::OPAY_EGYPT                => 'OPay Egypt',
            self::FLUTTERWAVE_PAN_AFRICA    => 'Flutterwave (Pan-African)',
            self::CHIPPER_CASH_PAN_AFRICA   => 'Chipper Cash (Pan-African)',
            self::WORLDREMIT_GLOBAL_TO_AFRICA => 'WorldRemit (Global to Africa)',
            self::PAYSTACK_NIGERIA          => 'Paystack Nigeria',
            self::PAYSTACK_GHANA            => 'Paystack Ghana',
            self::PAYSTACK_SOUTH_AFRICA     => 'Paystack South Africa',
            self::PAYSTACK_KENYA            => 'Paystack Kenya',
            self::VODACOM_MPESA_TANZANIA    => 'Vodacom M-Pesa Tanzania',
            self::VODACOM_MPESA_DRC         => 'Vodacom M-Pesa DRC',
            self::VODACOM_MPESA_MOZAMBIQUE  => 'Vodacom M-Pesa Mozambique',
            self::VODACOM_MPESA_LESOTHO     => 'Vodacom M-Pesa Lesotho',
            self::TIGO_PESA_TANZANIA        => 'Tigo Pesa Tanzania',
            self::TIGO_PESA_RWANDA          => 'Tigo Pesa Rwanda',
            self::HALOPESA_TANZANIA         => 'Halopesa Tanzania',
            self::EAZZYPAY_KENYA            => 'EazzyPay Kenya (Equity Bank)',
            self::MPAWA_TANZANIA            => 'M-Pawa Tanzania (Vodacom)',
            self::MOKASH_UGANDA             => 'MoKash Uganda (MTN)',
        };
    }

    public function countryCode(): string
    {
        return match ($this) {
            // Kenya
            self::MPESA_KENYA, self::AIRTEL_KENYA, self::EAZZYPAY_KENYA, self::PAYSTACK_KENYA => 'KE',

            // Tanzania
            self::MPESA_TANZANIA, self::AIRTEL_TANZANIA, self::VODACOM_MPESA_TANZANIA, self::TIGO_PESA_TANZANIA, self::HALOPESA_TANZANIA, self::MPAWA_TANZANIA => 'TZ',

            // Uganda
            self::MTN_MOMO_UGANDA, self::AIRTEL_UGANDA, self::MOKASH_UGANDA => 'UG',

            // Ghana
            self::MPESA_GHANA, self::MTN_MOMO_GHANA, self::PAYSTACK_GHANA => 'GH',

            // Nigeria
            self::MTN_MOMO_NIGERIA, self::AIRTEL_NIGERIA, self::PAGA_NIGERIA, self::OPAY_NIGERIA, self::PAYSTACK_NIGERIA, self::FLUTTERWAVE_PAN_AFRICA, self::CHIPPER_CASH_PAN_AFRICA => 'NG',

            // Rwanda
            self::MTN_MOMO_RWANDA, self::AIRTEL_RWANDA, self::TIGO_PESA_RWANDA => 'RW',

            // South Africa
            self::MTN_MOMO_SOUTH_AFRICA, self::PAYSTACK_SOUTH_AFRICA => 'ZA',

            // Ivory Coast
            self::MTN_MOMO_IVORY_COAST, self::ORANGE_MONEY_IVORY_COAST, self::WAVE_IVORY_COAST => 'CI',

            // Cameroon
            self::MTN_MOMO_CAMEROON, self::ORANGE_MONEY_CAMEROON => 'CM',

            // Senegal
            self::ORANGE_MONEY_SENEGAL, self::WAVE_SENEGAL => 'SN',

            // Mali
            self::ORANGE_MONEY_MALI => 'ML',

            // Burkina Faso
            self::ORANGE_MONEY_BURKINA_FASO => 'BF',

            // Guinea
            self::MTN_MOMO_GUINEA, self::ORANGE_MONEY_GUINEA => 'GN',

            // DRC
            self::MPESA_DRC, self::AIRTEL_DRC, self::ORANGE_MONEY_DRC, self::VODACOM_MPESA_DRC => 'CD',

            // Egypt
            self::MPESA_EGYPT, self::OPAY_EGYPT => 'EG',

            // Mozambique
            self::MPESA_MOZAMBIQUE, self::VODACOM_MPESA_MOZAMBIQUE => 'MZ',

            // Lesotho
            self::MPESA_LESOTHO, self::VODACOM_MPESA_LESOTHO => 'LS',

            // Benin
            self::MTN_MOMO_BENIN => 'BJ',

            // Congo
            self::MTN_MOMO_CONGO, self::AIRTEL_CONGO => 'CG',

            // Liberia
            self::MTN_MOMO_LIBERIA, self::ORANGE_MONEY_LIBERIA => 'LR',

            // South Sudan
            self::MTN_MOMO_SOUTH_SUDAN => 'SS',

            // Eswatini
            self::MTN_MOMO_ESWATINI => 'SZ',

            // Malawi
            self::AIRTEL_MALAWI => 'MW',

            // Zambia
            self::AIRTEL_ZAMBIA => 'ZM',

            // Gabon
            self::AIRTEL_GABON => 'GA',

            // Chad
            self::AIRTEL_CHAD => 'TD',

            // Madagascar
            self::AIRTEL_MADAGASCAR, self::ORANGE_MONEY_MADAGASCAR => 'MG',

            // Seychelles
            self::AIRTEL_SEYCHELLES => 'SC',

            // Niger
            self::AIRTEL_NIGER => 'NE',

            // Sierra Leone
            self::ORANGE_MONEY_SIERRA_LEONE => 'SL',

            // Botswana
            self::ORANGE_MONEY_BOTSWANA => 'BW',

            // Central African Republic
            self::ORANGE_MONEY_CENTRAL_AFRICAN_REPUBLIC => 'CF',

            // Equatorial Guinea
            self::ORANGE_MONEY_EQUATORIAL_GUINEA => 'GQ',

            // Guinea-Bissau
            self::ORANGE_MONEY_GUINEA_BISSAU => 'GW',

            // Morocco
            self::ORANGE_MONEY_MOROCCO => 'MA',

            // Tunisia
            self::ORANGE_MONEY_TUNISIA => 'TN',

            // Jordan
            self::ORANGE_MONEY_JORDAN => 'JO',

            // Zimbabwe
            self::ECOCASH_ZIMBABWE => 'ZW',

            // Pan-African (default to Kenya as reference)
            self::FLUTTERWAVE_PAN_AFRICA, self::CHIPPER_CASH_PAN_AFRICA, self::WORLDREMIT_GLOBAL_TO_AFRICA => 'KE',

            default => 'KE',
        };
    }

    public function currencyCode(): string
    {
        return match ($this->countryCode()) {
            'KE' => 'KES',
            'TZ' => 'TZS',
            'UG' => 'UGX',
            'GH' => 'GHS',
            'NG' => 'NGN',
            'RW' => 'RWF',
            'ZA' => 'ZAR',
            'CI' => 'XOF',
            'CM' => 'XAF',
            'SN' => 'XOF',
            'ML' => 'XOF',
            'BF' => 'XOF',
            'GN' => 'GNF',
            'CD' => 'CDF',
            'EG' => 'EGP',
            'MZ' => 'MZN',
            'LS' => 'LSL',
            'BJ' => 'XOF',
            'CG' => 'XAF',
            'LR' => 'LRD',
            'SS' => 'SSP',
            'SZ' => 'SZL',
            'MW' => 'MWK',
            'ZM' => 'ZMW',
            'GA' => 'XAF',
            'TD' => 'XAF',
            'MG' => 'MGA',
            'SC' => 'SCR',
            'NE' => 'XOF',
            'SL' => 'SLL',
            'BW' => 'BWP',
            'CF' => 'XAF',
            'GQ' => 'XAF',
            'GW' => 'XOF',
            'MA' => 'MAD',
            'TN' => 'TND',
            'JO' => 'JOD',
            'ZW' => 'ZWL',
            default => 'USD',
        };
    }

    public function phonePrefixes(): array
    {
        return match ($this) {
            // M-Pesa Kenya: 07xx, 01xx (Safaricom)
            self::MPESA_KENYA => ['2547', '2541'],

            // M-Pesa Tanzania: 065x, 067x, 075x, 076x, 077x, 078x (Vodacom)
            self::MPESA_TANZANIA => ['25565', '25567', '25575', '25576', '25577', '25578'],

            // MTN Uganda: 077x, 078x, 039x
            self::MTN_MOMO_UGANDA => ['25677', '25678', '25639'],

            // MTN Ghana: 024x, 054x, 055x, 059x
            self::MTN_MOMO_GHANA => ['23324', '23354', '23355', '23359'],

            // Airtel Kenya: 073x, 070x
            self::AIRTEL_KENYA => ['25473', '25470'],

            // Airtel Uganda: 075x, 070x
            self::AIRTEL_UGANDA => ['25675', '25670'],

            // Orange Money Senegal: 077x, 078x
            self::ORANGE_MONEY_SENEGAL => ['22177', '22178'],

            // Wave Senegal: 077x, 078x
            self::WAVE_SENEGAL => ['22177', '22178'],

            // EcoCash Zimbabwe: 077x, 078x, 073x
            self::ECOCASH_ZIMBABWE => ['26377', '26378', '26373'],

            // Paga Nigeria: all Nigerian numbers
            self::PAGA_NIGERIA => ['23470', '23480', '23481', '23490', '23491'],

            // OPay Nigeria: all Nigerian numbers
            self::OPAY_NIGERIA => ['23470', '23480', '23481', '23490', '23491'],

            // Flutterwave: all supported countries
            self::FLUTTERWAVE_PAN_AFRICA => ['234', '254', '233', '256', '255', '250', '27'],

            // Chipper Cash: all supported countries
            self::CHIPPER_CASH_PAN_AFRICA => ['234', '254', '233', '256', '255', '250', '27', '260', '265'],

            // WorldRemit: global
            self::WORLDREMIT_GLOBAL_TO_AFRICA => ['+'],

            // Paystack: Nigeria, Ghana, South Africa, Kenya
            self::PAYSTACK_NIGERIA => ['234'],
            self::PAYSTACK_GHANA => ['233'],
            self::PAYSTACK_SOUTH_AFRICA => ['27'],
            self::PAYSTACK_KENYA => ['254'],

            // Vodacom M-Pesa Tanzania
            self::VODACOM_MPESA_TANZANIA => ['25565', '25567', '25575', '25576', '25577', '25578'],

            // Tigo Pesa Tanzania
            self::TIGO_PESA_TANZANIA => ['25565', '25567', '25571', '25572'],

            // Halopesa Tanzania
            self::HALOPESA_TANZANIA => ['25565', '25567', '25571', '25572'],

            // M-Pawa Tanzania
            self::MPAWA_TANZANIA => ['25565', '25567', '25575', '25576', '25577', '25578'],

            // MoKash Uganda
            self::MOKASH_UGANDA => ['25677', '25678', '25639'],

            default => ['+'],
        };
    }

    public function apiBaseUrl(): string
    {
        return match ($this) {
            // M-Pesa Daraja API (Kenya)
            self::MPESA_KENYA => 'https://api.safaricom.co.ke/',

            // M-Pesa Tanzania (Vodacom)
            self::MPESA_TANZANIA => 'https://api.vodacom.co.tz/',

            // MTN MoMo (varies by country)
            self::MTN_MOMO_UGANDA => 'https://api.mtn.com/uganda/',
            self::MTN_MOMO_GHANA => 'https://api.mtn.com/ghana/',
            self::MTN_MOMO_RWANDA => 'https://api.mtn.com/rwanda/',

            // Airtel Money
            self::AIRTEL_KENYA => 'https://openapi.airtel.africa/kenya/',
            self::AIRTEL_UGANDA => 'https://openapi.airtel.africa/uganda/',
            self::AIRTEL_RWANDA => 'https://openapi.airtel.africa/rwanda/',
            self::AIRTEL_TANZANIA => 'https://openapi.airtel.africa/tanzania/',

            // Orange Money
            self::ORANGE_MONEY_SENEGAL => 'https://api.orange.com/senegal/',
            self::ORANGE_MONEY_IVORY_COAST => 'https://api.orange.com/ivory-coast/',

            // Wave
            self::WAVE_SENEGAL => 'https://api.wave.com/senegal/',
            self::WAVE_IVORY_COAST => 'https://api.wave.com/ivory-coast/',

            // EcoCash
            self::ECOCASH_ZIMBABWE => 'https://api.ecocash.co.zw/',

            // Paga
            self::PAGA_NIGERIA => 'https://api.paga.com/',

            // OPay
            self::OPAY_NIGERIA => 'https://api.opay.com/ng/',
            self::OPAY_EGYPT => 'https://api.opay.com/eg/',

            // Flutterwave
            self::FLUTTERWAVE_PAN_AFRICA => 'https://api.flutterwave.com/v3/',

            // Chipper Cash
            self::CHIPPER_CASH_PAN_AFRICA => 'https://api.chippercash.com/',

            // WorldRemit
            self::WORLDREMIT_GLOBAL_TO_AFRICA => 'https://api.worldremit.com/',

            // Paystack
            self::PAYSTACK_NIGERIA => 'https://api.paystack.co/',
            self::PAYSTACK_GHANA => 'https://api.paystack.co/',
            self::PAYSTACK_SOUTH_AFRICA => 'https://api.paystack.co/',
            self::PAYSTACK_KENYA => 'https://api.paystack.co/',

            // Vodacom
            self::VODACOM_MPESA_TANZANIA => 'https://api.vodacom.co.tz/',
            self::VODACOM_MPESA_DRC => 'https://api.vodacom.cd/',
            self::VODACOM_MPESA_MOZAMBIQUE => 'https://api.vodacom.co.mz/',
            self::VODACOM_MPESA_LESOTHO => 'https://api.vodacom.co.ls/',

            // Tigo
            self::TIGO_PESA_TANZANIA => 'https://api.tigo.com/tanzania/',
            self::TIGO_PESA_RWANDA => 'https://api.tigo.com/rwanda/',

            // Halopesa
            self::HALOPESA_TANZANIA => 'https://api.halopesa.com/',

            // EazzyPay
            self::EAZZYPAY_KENYA => 'https://api.equitybank.co.ke/',

            // M-Pawa
            self::MPAWA_TANZANIA => 'https://api.vodacom.co.tz/',

            // MoKash
            self::MOKASH_UGANDA => 'https://api.mtn.com/uganda/',

            default => 'https://api.example.com/',
        };
    }

    public function supportsWebhooks(): bool
    {
        return match ($this) {
            // Providers with webhook support
            self::MPESA_KENYA,
            self::MPESA_TANZANIA,
            self::MTN_MOMO_UGANDA,
            self::MTN_MOMO_GHANA,
            self::MTN_MOMO_RWANDA,
            self::AIRTEL_KENYA,
            self::AIRTEL_UGANDA,
            self::AIRTEL_RWANDA,
            self::ORANGE_MONEY_SENEGAL,
            self::ORANGE_MONEY_IVORY_COAST,
            self::WAVE_SENEGAL,
            self::WAVE_IVORY_COAST,
            self::PAGA_NIGERIA,
            self::OPAY_NIGERIA,
            self::OPAY_EGYPT,
            self::FLUTTERWAVE_PAN_AFRICA,
            self::CHIPPER_CASH_PAN_AFRICA,
            self::WORLDREMIT_GLOBAL_TO_AFRICA,
            self::PAYSTACK_NIGERIA,
            self::PAYSTACK_GHANA,
            self::PAYSTACK_SOUTH_AFRICA,
            self::PAYSTACK_KENYA,
            self::VODACOM_MPESA_TANZANIA,
            self::TIGO_PESA_TANZANIA,
            self::HALOPESA_TANZANIA,
            self::EAZZYPAY_KENYA => true,

            // Limited or no webhook support
            default => false,
        };
    }

    public function maxTransactionAmount(): int
    {
        // Amount in smallest currency unit (cents/kobo/etc.)
        return match ($this) {
            // M-Pesa Kenya: KES 300,000 per transaction
            self::MPESA_KENYA => 30_000_000,

            // MTN MoMo Uganda: UGX 7,000,000 per transaction
            self::MTN_MOMO_UGANDA => 7_000_000_00,

            // MTN MoMo Ghana: GHS 10,000 per transaction
            self::MTN_MOMO_GHANA => 1_000_000,

            // Airtel Kenya: KES 70,000 per transaction
            self::AIRTEL_KENYA => 7_000_000,

            // Wave Senegal: XOF 5,000,000 per transaction
            self::WAVE_SENEGAL => 500_000_00,

            // EcoCash Zimbabwe: ZWL limits vary
            self::ECOCASH_ZIMBABWE => 5_000_000,

            // Paga Nigeria: NGN 5,000,000 per transaction
            self::PAGA_NIGERIA => 500_000_00,

            // OPay Nigeria: NGN 5,000,000 per transaction
            self::OPAY_NIGERIA => 500_000_00,

            // Flutterwave: varies by country, NGN 10,000,000 default
            self::FLUTTERWAVE_PAN_AFRICA => 1_000_000_00,

            // Chipper Cash: varies by country
            self::CHIPPER_CASH_PAN_AFRICA => 500_000_00,

            // WorldRemit: varies by corridor
            self::WORLDREMIT_GLOBAL_TO_AFRICA => 1_000_000_00,

            // Paystack: NGN 10,000,000 per transaction
            self::PAYSTACK_NIGERIA => 1_000_000_00,
            self::PAYSTACK_GHANA => 200_000,
            self::PAYSTACK_KENYA => 7_000_000,
            self::PAYSTACK_SOUTH_AFRICA => 5_000_000,

            // Vodacom M-Pesa Tanzania: TZS 3,000,000
            self::VODACOM_MPESA_TANZANIA => 3_000_000_00,

            // Tigo Pesa Tanzania: TZS 3,000,000
            self::TIGO_PESA_TANZANIA => 3_000_000_00,

            // Default conservative limit
            default => 1_000_000_00,
        };
    }

    public function minTransactionAmount(): int
    {
        return match ($this) {
            // Most providers have minimum of 1 unit
            self::MPESA_KENYA => 100, // KES 1
            self::MTN_MOMO_UGANDA => 100, // UGX 1
            self::WAVE_SENEGAL => 100, // XOF 1
            default => 100,
        };
    }

    public function transactionFeePercent(): float
    {
        // Typical fee percentage (varies by amount, KYC tier, etc.)
        return match ($this) {
            self::MPESA_KENYA => 0.015, // ~1.5%
            self::MTN_MOMO_UGANDA => 0.02, // ~2%
            self::MTN_MOMO_GHANA => 0.015,
            self::AIRTEL_KENYA => 0.015,
            self::WAVE_SENEGAL => 0.01, // ~1%
            self::ECOCASH_ZIMBABWE => 0.025,
            self::PAGA_NIGERIA => 0.015,
            self::OPAY_NIGERIA => 0.01,
            self::FLUTTERWAVE_PAN_AFRICA => 0.014, // 1.4%
            self::CHIPPER_CASH_PAN_AFRICA => 0.01,
            self::WORLDREMIT_GLOBAL_TO_AFRICA => 0.03,
            self::PAYSTACK_NIGERIA => 0.015,
            self::VODACOM_MPESA_TANZANIA => 0.015,
            self::TIGO_PESA_TANZANIA => 0.015,
            default => 0.02,
        };
    }

    public function isActive(): bool
    {
        // All defined providers are active
        return true;
    }

    public function kycRequired(): bool
    {
        // Most mobile money providers require KYC for higher limits
        return true;
    }

    /**
     * Get all providers for a specific country.
     *
     * @return array<self>
     */
    public static function forCountry(string $countryCode): array
    {
        return array_filter(self::cases(), fn (self $provider) => $provider->countryCode() === strtoupper($countryCode));
    }

    /**
     * Detect provider from phone number.
     *
     * @return self|null
     */
    public static function detectFromPhoneNumber(string $phoneNumber): ?self
    {
        $normalized = preg_replace('/^\+|^00/', '', $phoneNumber);

        foreach (self::cases() as $provider) {
            foreach ($provider->phonePrefixes() as $prefix) {
                if (str_starts_with($normalized, $prefix)) {
                    return $provider;
                }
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
            $labels[$case->value] = $case->label();
        }
        return $labels;
    }
}