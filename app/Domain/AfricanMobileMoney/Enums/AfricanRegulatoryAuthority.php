<?php

declare(strict_types=1);

namespace App\Domain\AfricanMobileMoney\Enums;

/**
 * African regulatory authorities for financial compliance.
 *
 * Covers central banks, revenue authorities, and financial regulators
 * across 20+ African countries.
 */
enum AfricanRegulatoryAuthority: string
{
    // Central Banks
    case CBK = 'cbk';           // Central Bank of Kenya
    case BOU = 'bou';           // Bank of Uganda
    case BNR = 'bnr';           // National Bank of Rwanda
    case BOT = 'bot';           // Bank of Tanzania
    case CBN = 'cbn';           // Central Bank of Nigeria
    case SARB = 'sarb';         // South African Reserve Bank
    case BOG = 'bog';           // Bank of Ghana
    case BCEAO = 'bceao';       // Central Bank of West African States (UEMOA)
    case BEAC = 'beac';         // Bank of Central African States (CEMAC)
    case BCC = 'bcc';           // Central Bank of Congo (DRC)
    case BCT = 'bct';           // Central Bank of Tunisia
    case BAM = 'bam';           // Bank Al-Maghrib (Morocco)
    case CBE = 'cbe';           // Central Bank of Egypt
    case BNRW = 'bnrw';         // National Bank of Rwanda (alternative code)
    case BMA = 'bma';           // Bank of Mauritius
    case CBS = 'cbs';           // Central Bank of Seychelles
    case RBM = 'rbm';           // Reserve Bank of Malawi
    case BOZ = 'boz';           // Bank of Zambia
    case BON = 'bon';           // Bank of Namibia
    case CBSL = 'cbsl';         // Central Bank of Sri Lanka (not Africa, for reference)
    case BSL = 'bsl';           // Bank of Sierra Leone
    case CBL = 'cbl';           // Central Bank of Liberia
    case BOM = 'bom';           // Bank of Mozambique
    case CBSG = 'cbsg';         // Central Bank of Sao Tome and Principe
    case BCRG = 'bcrg';         // Central Bank of Guinea
    case BCV = 'bcv';           // Bank of Cabo Verde
    case BCTG = 'bctg';         // Central Bank of Gambia
    case BEAC_CA = 'beac_ca';   // BEAC for Central African Republic
    case BEAC_CD = 'beac_cd';   // BEAC for Chad
    case BEAC_CG = 'beac_cg';   // BEAC for Congo
    case BEAC_GQ = 'beac_gq';   // BEAC for Equatorial Guinea
    case BEAC_GA = 'beac_ga';   // BEAC for Gabon

    // Revenue Authorities (Tax Compliance)
    case KRA = 'kra';           // Kenya Revenue Authority
    case URA = 'ura';           // Uganda Revenue Authority
    case RRA = 'rra';           // Rwanda Revenue Authority
    case TRA = 'tra';           // Tanzania Revenue Authority
    case FIRS = 'firs';         // Federal Inland Revenue Service (Nigeria)
    case SARS = 'sars';         // South African Revenue Service
    case GRA = 'gra';           // Ghana Revenue Authority
    case ZIMRA = 'zimra';       // Zimbabwe Revenue Authority
    case ZRA = 'zra';           // Zambia Revenue Authority
    case MRA = 'mra';           // Malawi Revenue Authority
    case NRA = 'nra';           // National Revenue Authority (Sierra Leone)
    case LRA = 'lra';           // Liberia Revenue Authority
    case OBR = 'obr';           // Office Burundais des Recettes (Burundi)
    case DGI = 'dgi';           // Direction Générale des Impôts (various Francophone countries)
    case DGA = 'dga';           // Direction Générale des Impôts (Senegal)
    case DGI_CI = 'dgi_ci';     // DGI Ivory Coast
    case DGI_CM = 'dgi_cm';     // DGI Cameroon
    case DGI_CD = 'dgi_cd';     // DGI DRC
    case DGI_MA = 'dgi_ma';     // DGI Morocco
    case DGI_TN = 'dgi_tn';     // DGI Tunisia
    case DGI_DZ = 'dgi_dz';     // DGI Algeria
    case DGI_ML = 'dgi_ml';     // DGI Mali
    case DGI_BF = 'dgi_bf';     // DGI Burkina Faso
    case DGI_NE = 'dgi_ne';     // DGI Niger
    case DGI_BJ = 'dgi_bj';     // DGI Benin
    case DGI_TG = 'dgi_tg';     // DGI Togo
    case DGI_GW = 'dgi_gw';     // DGI Guinea-Bissau
    case DGI_CF = 'dgi_cf';     // DGI Central African Republic
    case DGI_TD = 'dgi_td';     // DGI Chad
    case DGI_GQ = 'dgi_gq';     // DGI Equatorial Guinea
    case DGI_GA = 'dgi_ga';     // DGI Gabon
    case DGI_CV = 'dgi_cv';     // DGI Cabo Verde
    case DGI_ST = 'dgi_st';     // DGI Sao Tome and Principe
    case DGI_SL = 'dgi_sl';     // DGI Sierra Leone
    case DGI_LR = 'dgi_lr';     // DGI Liberia
    case DGI_GM = 'dgi_gm';     // DGI Gambia
    case DGI_GN = 'dgi_gn';     // DGI Guinea
    case DGI_MR = 'dgi_mr';     // DGI Mauritania
    case DGI_SD = 'dgi_sd';     // DGI Sudan
    case DGI_SS = 'dgi_ss';     // DGI South Sudan
    case DGI_ER = 'dgi_er';     // DGI Eritrea
    case DGI_DJ = 'dgi_dj';     // DGI Djibouti
    case DGI_SO = 'dgi_so';     // DGI Somalia
    case DGI_ET = 'dgi_et';     // DGI Ethiopia
    case DGI_KE = 'dgi_ke';     // DGI Kenya (alternative to KRA)
    case DGI_UG = 'dgi_ug';     // DGI Uganda (alternative to URA)
    case DGI_RW = 'dgi_rw';     // DGI Rwanda (alternative to RRA)
    case DGI_TZ = 'dgi_tz';     // DGI Tanzania (alternative to TRA)
    case DGI_MW = 'dgi_mw';     // DGI Malawi (alternative to MRA)
    case DGI_MU = 'dgi_mu';     // DGI Mauritius
    case DGI_SC = 'dgi_sc';     // DGI Seychelles
    case DGI_MZ = 'dgi_mz';     // DGI Mozambique
    case DGI_AO = 'dgi_ao';     // DGI Angola
    case DGI_NA = 'dgi_na';     // DGI Namibia
    case DGI_BW = 'dgi_bw';     // DGI Botswana
    case DGI_SZ = 'dgi_sz';     // DGI Eswatini
    case DGI_LS = 'dgi_ls';     // DGI Lesotho

    // Financial Intelligence Units (AML/CFT)
    case FIU_KENYA = 'fiu_kenya';       // Financial Reporting Centre (Kenya)
    case FIU_UGANDA = 'fiu_uganda';     // Financial Intelligence Authority (Uganda)
    case FIU_RWANDA = 'fiu_rwanda';     // National Bank of Rwanda FIU
    case FIU_TANZANIA = 'fiu_tanzania'; // Financial Intelligence Unit (Tanzania)
    case FIU_NIGERIA = 'fiu_nigeria';   // Nigerian Financial Intelligence Unit (NFIU)
    case FIU_GHANA = 'fiu_ghana';       // Financial Intelligence Centre (Ghana)
    case FIU_SOUTH_AFRICA = 'fiu_sa';   // Financial Intelligence Centre (South Africa)
    case FIU_RWANDA_ALT = 'fiu_rw';     // Alternative code
    case FIU_UGANDA_ALT = 'fiu_ug';     // Alternative code
    case FIU_KENYA_ALT = 'fiu_ke';      // Alternative code
    case FIU_TZ = 'fiu_tz';             // Alternative code
    case FIU_NG = 'fiu_ng';             // Alternative code
    case FIU_GH = 'fiu_gh';             // Alternative code
    case FIU_ZA = 'fiu_za';             // Alternative code

    // Data Protection Authorities
    case ODPC = 'odpc';         // Office of the Data Protection Commissioner (Kenya)
    case PDPC = 'pdpc';         // Personal Data Protection Commission (Nigeria)
    case PDPO = 'pdpo';         // Personal Data Protection Office (Ghana)
    case ICASA = 'icasa';       // Independent Communications Authority (South Africa)
    case ODPC_UG = 'odpc_ug';   // Uganda Data Protection
    case ODPC_RW = 'odpc_rw';   // Rwanda Data Protection
    case ODPC_TZ = 'odpc_tz';   // Tanzania Data Protection

    // Sector-specific regulators
    case CMA_KENYA = 'cma_ke';          // Capital Markets Authority (Kenya)
    case CMA_UGANDA = 'cma_ug';         // Capital Markets Authority (Uganda)
    case CMA_RWANDA = 'cma_rw';         // Capital Markets Authority (Rwanda)
    case CMA_TANZANIA = 'cma_tz';       // Capital Markets and Securities Authority (Tanzania)
    case SEC_NIGERIA = 'sec_ng';        // Securities and Exchange Commission (Nigeria)
    case SEC_GHANA = 'sec_gh';          // Securities and Exchange Commission (Ghana)
    case FSCA = 'fsca';                 // Financial Sector Conduct Authority (South Africa)
    case PA = 'pa';                     // Prudential Authority (South Africa)
    case NSE = 'nse';                   // Nairobi Securities Exchange
    case USE = 'use';                   // Uganda Securities Exchange
    case RSE = 'rse';                   // Rwanda Stock Exchange
    case DSE = 'dse';                   // Dar es Salaam Stock Exchange
    case NSE_NG = 'nse_ng';             // Nigerian Exchange Group
    case GSE = 'gse';                   // Ghana Stock Exchange
    case JSE = 'jse';                   // Johannesburg Stock Exchange

    // Insurance regulators
    case IRA_KENYA = 'ira_ke';          // Insurance Regulatory Authority (Kenya)
    case IRA_UGANDA = 'ira_ug';         // Insurance Regulatory Authority (Uganda)
    case NAICOM = 'naicom';             // National Insurance Commission (Nigeria)
    case NIC_GHANA = 'nic_gh';          // National Insurance Commission (Ghana)
    case FSCA_INS = 'fsca_ins';         // FSCA Insurance (South Africa)

    // Pension regulators
    case RBA_KENYA = 'rba_ke';          // Retirement Benefits Authority (Kenya)
    case URBRA = 'urbra';               // Uganda Retirement Benefits Regulatory Authority
    case PENCOM = 'pencom';             // National Pension Commission (Nigeria)
    case NPRA = 'npra';                 // National Pensions Regulatory Authority (Ghana)

    // Payment system regulators
    case KEPSA = 'kepsa';               // Kenya Payment System Act
    case NPS = 'nps';                   // National Payment System (various)
    case NIBSS = 'nibss';               // Nigeria Inter-Bank Settlement System
    case GHIPSS = 'ghipss';             // Ghana Interbank Payment and Settlement Systems
    case TSS = 'tss';                   // Tanzania Settlement System
    case UG_PAY = 'ug_pay';             // Uganda Payment System
    case RW_PAY = 'rw_pay';             // Rwanda Payment System
    case ZIM_PAY = 'zim_pay';           // Zimbabwe Payment System
    case SAMOS = 'samos';               // South African Multiple Option Settlement
    case RTC = 'rtc';                   // Real Time Clearing (South Africa)

    // Regional bodies
    case EAC = 'eac';                   // East African Community
    case SADC = 'sadc';                 // Southern African Development Community
    case ECOWAS = 'ecowas';             // Economic Community of West African States
    case COMESA = 'comesa';             // Common Market for Eastern and Southern Africa
    case IGAD = 'igad';                 // Intergovernmental Authority on Development
    case ECCAS = 'eccas';               // Economic Community of Central African States
    case AMU = 'amu';                   // Arab Maghreb Union
    case CEN_SAD = 'cen_sad';           // Community of Sahel-Saharan States
    case AFCFTA = 'afcfta';             // African Continental Free Trade Area

    public function name(): string
    {
        return match ($this) {
            // Central Banks
            self::CBK => 'Central Bank of Kenya',
            self::BOU => 'Bank of Uganda',
            self::BNR => 'National Bank of Rwanda',
            self::BOT => 'Bank of Tanzania',
            self::CBN => 'Central Bank of Nigeria',
            self::SARB => 'South African Reserve Bank',
            self::BOG => 'Bank of Ghana',
            self::BCEAO => 'Central Bank of West African States (BCEAO)',
            self::BEAC => 'Bank of Central African States (BEAC)',
            self::BCC => 'Central Bank of Congo',
            self::BCT => 'Central Bank of Tunisia',
            self::BAM => 'Bank Al-Maghrib (Morocco)',
            self::CBE => 'Central Bank of Egypt',
            self::BMA => 'Bank of Mauritius',
            self::CBS => 'Central Bank of Seychelles',
            self::RBM => 'Reserve Bank of Malawi',
            self::BOZ => 'Bank of Zambia',
            self::BON => 'Bank of Namibia',
            self::BSL => 'Bank of Sierra Leone',
            self::CBL => 'Central Bank of Liberia',
            self::BOM => 'Bank of Mozambique',
            self::CBSG => 'Central Bank of Sao Tome and Principe',
            self::BCRG => 'Central Bank of Guinea',
            self::BCV => 'Bank of Cabo Verde',
            self::BCTG => 'Central Bank of Gambia',
            self::BEAC_CA => 'BEAC (Central African Republic)',
            self::BEAC_CD => 'BEAC (Chad)',
            self::BEAC_CG => 'BEAC (Congo)',
            self::BEAC_GQ => 'BEAC (Equatorial Guinea)',
            self::BEAC_GA => 'BEAC (Gabon)',

            // Revenue Authorities
            self::KRA => 'Kenya Revenue Authority',
            self::URA => 'Uganda Revenue Authority',
            self::RRA => 'Rwanda Revenue Authority',
            self::TRA => 'Tanzania Revenue Authority',
            self::FIRS => 'Federal Inland Revenue Service (Nigeria)',
            self::SARS => 'South African Revenue Service',
            self::GRA => 'Ghana Revenue Authority',
            self::ZIMRA => 'Zimbabwe Revenue Authority',
            self::ZRA => 'Zambia Revenue Authority',
            self::MRA => 'Malawi Revenue Authority',
            self::NRA => 'National Revenue Authority (Sierra Leone)',
            self::LRA => 'Liberia Revenue Authority',
            self::OBR => 'Office Burundais des Recettes (Burundi)',
            self::DGI => 'Direction Générale des Impôts',
            self::DGA => 'Direction Générale des Impôts (Senegal)',
            self::DGI_CI => 'DGI Ivory Coast',
            self::DGI_CM => 'DGI Cameroon',
            self::DGI_CD => 'DGI DRC',
            self::DGI_MA => 'DGI Morocco',
            self::DGI_TN => 'DGI Tunisia',
            self::DGI_DZ => 'DGI Algeria',
            self::DGI_ML => 'DGI Mali',
            self::DGI_BF => 'DGI Burkina Faso',
            self::DGI_NE => 'DGI Niger',
            self::DGI_BJ => 'DGI Benin',
            self::DGI_TG => 'DGI Togo',
            self::DGI_GW => 'DGI Guinea-Bissau',
            self::DGI_CF => 'DGI Central African Republic',
            self::DGI_TD => 'DGI Chad',
            self::DGI_GQ => 'DGI Equatorial Guinea',
            self::DGI_GA => 'DGI Gabon',
            self::DGI_CV => 'DGI Cabo Verde',
            self::DGI_ST => 'DGI Sao Tome and Principe',
            self::DGI_SL => 'DGI Sierra Leone',
            self::DGI_LR => 'DGI Liberia',
            self::DGI_GM => 'DGI Gambia',
            self::DGI_GN => 'DGI Guinea',
            self::DGI_MR => 'DGI Mauritania',
            self::DGI_SD => 'DGI Sudan',
            self::DGI_SS => 'DGI South Sudan',
            self::DGI_ER => 'DGI Eritrea',
            self::DGI_DJ => 'DGI Djibouti',
            self::DGI_SO => 'DGI Somalia',
            self::DGI_ET => 'DGI Ethiopia',
            self::DGI_KE => 'DGI Kenya',
            self::DGI_UG => 'DGI Uganda',
            self::DGI_RW => 'DGI Rwanda',
            self::DGI_TZ => 'DGI Tanzania',
            self::DGI_MW => 'DGI Malawi',
            self::DGI_MU => 'DGI Mauritius',
            self::DGI_SC => 'DGI Seychelles',
            self::DGI_MZ => 'DGI Mozambique',
            self::DGI_AO => 'DGI Angola',
            self::DGI_NA => 'DGI Namibia',
            self::DGI_BW => 'DGI Botswana',
            self::DGI_SZ => 'DGI Eswatini',
            self::DGI_LS => 'DGI Lesotho',

            // Financial Intelligence Units
            self::FIU_KENYA => 'Financial Reporting Centre (Kenya)',
            self::FIU_UGANDA => 'Financial Intelligence Authority (Uganda)',
            self::FIU_RWANDA => 'National Bank of Rwanda FIU',
            self::FIU_TANZANIA => 'Financial Intelligence Unit (Tanzania)',
            self::FIU_NIGERIA => 'Nigerian Financial Intelligence Unit (NFIU)',
            self::FIU_GHANA => 'Financial Intelligence Centre (Ghana)',
            self::FIU_SOUTH_AFRICA => 'Financial Intelligence Centre (South Africa)',
            self::FIU_RWANDA_ALT => 'FIU Rwanda',
            self::FIU_UGANDA_ALT => 'FIU Uganda',
            self::FIU_KENYA_ALT => 'FIU Kenya',
            self::FIU_TZ => 'FIU Tanzania',
            self::FIU_NG => 'FIU Nigeria',
            self::FIU_GH => 'FIU Ghana',
            self::FIU_ZA => 'FIU South Africa',

            // Data Protection
            self::ODPC => 'Office of the Data Protection Commissioner (Kenya)',
            self::PDPC => 'Personal Data Protection Commission (Nigeria)',
            self::PDPO => 'Personal Data Protection Office (Ghana)',
            self::ICASA => 'Independent Communications Authority (South Africa)',
            self::ODPC_UG => 'Uganda Data Protection',
            self::ODPC_RW => 'Rwanda Data Protection',
            self::ODPC_TZ => 'Tanzania Data Protection',

            // Capital Markets
            self::CMA_KENYA => 'Capital Markets Authority (Kenya)',
            self::CMA_UGANDA => 'Capital Markets Authority (Uganda)',
            self::CMA_RWANDA => 'Capital Markets Authority (Rwanda)',
            self::CMA_TANZANIA => 'Capital Markets and Securities Authority (Tanzania)',
            self::SEC_NIGERIA => 'Securities and Exchange Commission (Nigeria)',
            self::SEC_GHANA => 'Securities and Exchange Commission (Ghana)',
            self::FSCA => 'Financial Sector Conduct Authority (South Africa)',
            self::PA => 'Prudential Authority (South Africa)',
            self::NSE => 'Nairobi Securities Exchange',
            self::USE => 'Uganda Securities Exchange',
            self::RSE => 'Rwanda Stock Exchange',
            self::DSE => 'Dar es Salaam Stock Exchange',
            self::NSE_NG => 'Nigerian Exchange Group',
            self::GSE => 'Ghana Stock Exchange',
            self::JSE => 'Johannesburg Stock Exchange',

            // Insurance
            self::IRA_KENYA => 'Insurance Regulatory Authority (Kenya)',
            self::IRA_UGANDA => 'Insurance Regulatory Authority (Uganda)',
            self::NAICOM => 'National Insurance Commission (Nigeria)',
            self::NIC_GHANA => 'National Insurance Commission (Ghana)',
            self::FSCA_INS => 'FSCA Insurance (South Africa)',

            // Pensions
            self::RBA_KENYA => 'Retirement Benefits Authority (Kenya)',
            self::URBRA => 'Uganda Retirement Benefits Regulatory Authority',
            self::PENCOM => 'National Pension Commission (Nigeria)',
            self::NPRA => 'National Pensions Regulatory Authority (Ghana)',

            // Payment Systems
            self::KEPSA => 'Kenya Payment System Act',
            self::NPS => 'National Payment System',
            self::NIBSS => 'Nigeria Inter-Bank Settlement System',
            self::GHIPSS => 'Ghana Interbank Payment and Settlement Systems',
            self::TSS => 'Tanzania Settlement System',
            self::UG_PAY => 'Uganda Payment System',
            self::RW_PAY => 'Rwanda Payment System',
            self::ZIM_PAY => 'Zimbabwe Payment System',
            self::SAMOS => 'South African Multiple Option Settlement',
            self::RTC => 'Real Time Clearing (South Africa)',

            // Regional Bodies
            self::EAC => 'East African Community',
            self::SADC => 'Southern African Development Community',
            self::ECOWAS => 'Economic Community of West African States',
            self::COMESA => 'Common Market for Eastern and Southern Africa',
            self::IGAD => 'Intergovernmental Authority on Development',
            self::ECCAS => 'Economic Community of Central African States',
            self::AMU => 'Arab Maghreb Union',
            self::CEN_SAD => 'Community of Sahel-Saharan States',
            self::AFCFTA => 'African Continental Free Trade Area',
        };
    }

    public function countryCode(): string
    {
        return match ($this) {
            // Central Banks - single country
            self::CBK => 'KE',
            self::BOU => 'UG',
            self::BNR => 'RW',
            self::BOT => 'TZ',
            self::CBN => 'NG',
            self::SARB => 'ZA',
            self::BOG => 'GH',
            self::BCC => 'CD',
            self::BCT => 'TN',
            self::BAM => 'MA',
            self::CBE => 'EG',
            self::BMA => 'MU',
            self::CBS => 'SC',
            self::RBM => 'MW',
            self::BOZ => 'ZM',
            self::BON => 'NA',
            self::BSL => 'SL',
            self::CBL => 'LR',
            self::BOM => 'MZ',
            self::CBSG => 'ST',
            self::BCRG => 'GN',
            self::BCV => 'CV',
            self::BCTG => 'GM',
            self::BEAC_CA => 'CF',
            self::BEAC_CD => 'TD',
            self::BEAC_CG => 'CG',
            self::BEAC_GQ => 'GQ',
            self::BEAC_GA => 'GA',

            // Regional Central Banks
            self::BCEAO => 'XOF', // Benin, Burkina Faso, Guinea-Bissau, Ivory Coast, Mali, Niger, Senegal, Togo
            self::BEAC => 'XAF',  // Cameroon, CAR, Chad, Congo, Equatorial Guinea, Gabon

            // Revenue Authorities
            self::KRA => 'KE',
            self::URA => 'UG',
            self::RRA => 'RW',
            self::TRA => 'TZ',
            self::FIRS => 'NG',
            self::SARS => 'ZA',
            self::GRA => 'GH',
            self::ZIMRA => 'ZW',
            self::ZRA => 'ZM',
            self::MRA => 'MW',
            self::NRA => 'SL',
            self::LRA => 'LR',
            self::OBR => 'BI',
            self::DGA => 'SN',
            self::DGI_CI => 'CI',
            self::DGI_CM => 'CM',
            self::DGI_CD => 'CD',
            self::DGI_MA => 'MA',
            self::DGI_TN => 'TN',
            self::DGI_DZ => 'DZ',
            self::DGI_ML => 'ML',
            self::DGI_BF => 'BF',
            self::DGI_NE => 'NE',
            self::DGI_BJ => 'BJ',
            self::DGI_TG => 'TG',
            self::DGI_GW => 'GW',
            self::DGI_CF => 'CF',
            self::DGI_TD => 'TD',
            self::DGI_GQ => 'GQ',
            self::DGI_GA => 'GA',
            self::DGI_CV => 'CV',
            self::DGI_ST => 'ST',
            self::DGI_SL => 'SL',
            self::DGI_LR => 'LR',
            self::DGI_GM => 'GM',
            self::DGI_GN => 'GN',
            self::DGI_MR => 'MR',
            self::DGI_SD => 'SD',
            self::DGI_SS => 'SS',
            self::DGI_ER => 'ER',
            self::DGI_DJ => 'DJ',
            self::DGI_SO => 'SO',
            self::DGI_ET => 'ET',
            self::DGI_KE => 'KE',
            self::DGI_UG => 'UG',
            self::DGI_RW => 'RW',
            self::DGI_TZ => 'TZ',
            self::DGI_MW => 'MW',
            self::DGI_MU => 'MU',
            self::DGI_SC => 'SC',
            self::DGI_MZ => 'MZ',
            self::DGI_AO => 'AO',
            self::DGI_NA => 'NA',
            self::DGI_BW => 'BW',
            self::DGI_SZ => 'SZ',
            self::DGI_LS => 'LS',

            // FIUs
            self::FIU_KENYA, self::FIU_KENYA_ALT => 'KE',
            self::FIU_UGANDA, self::FIU_UGANDA_ALT => 'UG',
            self::FIU_RWANDA, self::FIU_RWANDA_ALT => 'RW',
            self::FIU_TANZANIA, self::FIU_TZ => 'TZ',
            self::FIU_NIGERIA, self::FIU_NG => 'NG',
            self::FIU_GHANA, self::FIU_GH => 'GH',
            self::FIU_SOUTH_AFRICA, self::FIU_ZA => 'ZA',

            // Data Protection
            self::ODPC => 'KE',
            self::PDPC => 'NG',
            self::PDPO => 'GH',
            self::ICASA => 'ZA',
            self::ODPC_UG => 'UG',
            self::ODPC_RW => 'RW',
            self::ODPC_TZ => 'TZ',

            // Capital Markets
            self::CMA_KENYA => 'KE',
            self::CMA_UGANDA => 'UG',
            self::CMA_RWANDA => 'RW',
            self::CMA_TANZANIA => 'TZ',
            self::SEC_NIGERIA => 'NG',
            self::SEC_GHANA => 'GH',
            self::FSCA => 'ZA',
            self::PA => 'ZA',
            self::NSE => 'KE',
            self::USE => 'UG',
            self::RSE => 'RW',
            self::DSE => 'TZ',
            self::NSE_NG => 'NG',
            self::GSE => 'GH',
            self::JSE => 'ZA',

            // Insurance
            self::IRA_KENYA => 'KE',
            self::IRA_UGANDA => 'UG',
            self::NAICOM => 'NG',
            self::NIC_GHANA => 'GH',
            self::FSCA_INS => 'ZA',

            // Pensions
            self::RBA_KENYA => 'KE',
            self::URBRA => 'UG',
            self::PENCOM => 'NG',
            self::NPRA => 'GH',

            // Payment Systems
            self::KEPSA => 'KE',
            self::NIBSS => 'NG',
            self::GHIPSS => 'GH',
            self::TSS => 'TZ',
            self::UG_PAY => 'UG',
            self::RW_PAY => 'RW',
            self::ZIM_PAY => 'ZW',
            self::SAMOS => 'ZA',
            self::RTC => 'ZA',

            // Regional Bodies (multi-country)
            self::EAC => 'EAC',       // KE, UG, TZ, RW, BI, SS, CD, SO
            self::SADC => 'SADC',     // ZA, BW, LS, NA, SZ, ZM, ZW, MW, MZ, MU, SC, SZ
            self::ECOWAS => 'ECOWAS', // NG, GH, CI, SN, BF, ML, NE, TG, BJ, GW, CV, SL, LR, GM, GN
            self::COMESA => 'COMESA', // EG, LY, SD, ET, ER, DJ, SO, KE, UG, TZ, RW, BI, MW, ZM, ZW, MZ, MU, SC, KM
            self::IGAD => 'IGAD',     // DJ, ER, ET, KE, SO, SS, SD, UG
            self::ECCAS => 'ECCAS',   // AO, CF, TD, CG, GQ, GA, CD, ST
            self::AMU => 'AMU',       // MA, DZ, TN, LY, MR
            self::CEN_SAD => 'CEN_SAD', // Multi-country
            self::AFCFTA => 'AFCFTA', // All 54 AU member states

            default => 'XX',
        };
    }

    public function type(): string
    {
        return match (true) {
            in_array($this, [
                self::CBK, self::BOU, self::BNR, self::BOT, self::CBN, self::SARB,
                self::BOG, self::BCEAO, self::BEAC, self::BCC, self::BCT, self::BAM,
                self::CBE, self::BMA, self::CBS, self::RBM, self::BOZ, self::BON,
                self::BSL, self::CBL, self::BOM, self::CBSG, self::BCRG, self::BCV,
                self::BCTG, self::BEAC_CA, self::BEAC_CD, self::BEAC_CG, self::BEAC_GQ,
                self::BEAC_GA,
            ], true) => 'central_bank',

            in_array($this, [
                self::KRA, self::URA, self::RRA, self::TRA, self::FIRS, self::SARS,
                self::GRA, self::ZIMRA, self::ZRA, self::MRA, self::NRA, self::LRA,
                self::OBR, self::DGI, self::DGA, self::DGI_CI, self::DGI_CM, self::DGI_CD,
                self::DGI_MA, self::DGI_TN, self::DGI_DZ, self::DGI_ML, self::DGI_BF,
                self::DGI_NE, self::DGI_BJ, self::DGI_TG, self::DGI_GW, self::DGI_CF,
                self::DGI_TD, self::DGI_GQ, self::DGI_GA, self::DGI_CV, self::DGI_ST,
                self::DGI_SL, self::DGI_LR, self::DGI_GM, self::DGI_GN, self::DGI_MR,
                self::DGI_SD, self::DGI_SS, self::DGI_ER, self::DGI_DJ, self::DGI_SO,
                self::DGI_ET, self::DGI_KE, self::DGI_UG, self::DGI_RW, self::DGI_TZ,
                self::DGI_MW, self::DGI_MU, self::DGI_SC, self::DGI_MZ, self::DGI_AO,
                self::DGI_NA, self::DGI_BW, self::DGI_SZ, self::DGI_LS,
            ], true) => 'revenue_authority',

            in_array($this, [
                self::FIU_KENYA, self::FIU_UGANDA, self::FIU_RWANDA, self::FIU_TANZANIA,
                self::FIU_NIGERIA, self::FIU_GHANA, self::FIU_SOUTH_AFRICA,
                self::FIU_RWANDA_ALT, self::FIU_UGANDA_ALT, self::FIU_KENYA_ALT,
                self::FIU_TZ, self::FIU_NG, self::FIU_GH, self::FIU_ZA,
            ], true) => 'financial_intelligence_unit',

            in_array($this, [
                self::ODPC, self::PDPC, self::PDPO, self::ICASA,
                self::ODPC_UG, self::ODPC_RW, self::ODPC_TZ,
            ], true) => 'data_protection',

            in_array($this, [
                self::CMA_KENYA, self::CMA_UGANDA, self::CMA_RWANDA, self::CMA_TANZANIA,
                self::SEC_NIGERIA, self::SEC_GHANA, self::FSCA, self::PA,
                self::NSE, self::USE, self::RSE, self::DSE, self::NSE_NG, self::GSE, self::JSE,
            ], true) => 'capital_markets',

            in_array($this, [
                self::IRA_KENYA, self::IRA_UGANDA, self::NAICOM, self::NIC_GHANA,
                self::FSCA_INS,
            ], true) => 'insurance',

            in_array($this, [
                self::RBA_KENYA, self::URBRA, self::PENCOM, self::NPRA,
            ], true) => 'pensions',

            in_array($this, [
                self::KEPSA, self::NPS, self::NIBSS, self::GHIPSS, self::TSS,
                self::UG_PAY, self::RW_PAY, self::ZIM_PAY, self::SAMOS, self::RTC,
            ], true) => 'payment_system',

            in_array($this, [
                self::EAC, self::SADC, self::ECOWAS, self::COMESA, self::IGAD,
                self::ECCAS, self::AMU, self::CEN_SAD, self::AFCFTA,
            ], true) => 'regional_body',

            default => 'other',
        };
    }

    public function website(): string
    {
        return match ($this) {
            self::CBK => 'https://www.centralbank.go.ke',
            self::BOU => 'https://www.bou.or.ug',
            self::BNR => 'https://www.bnr.rw',
            self::BOT => 'https://www.bot.go.tz',
            self::CBN => 'https://www.cbn.gov.ng',
            self::SARB => 'https://www.resbank.co.za',
            self::BOG => 'https://www.bog.gov.gh',
            self::BCEAO => 'https://www.bceao.int',
            self::BEAC => 'https://www.beac.int',
            self::KRA => 'https://www.kra.go.ke',
            self::URA => 'https://www.ura.go.ug',
            self::RRA => 'https://www.rra.gov.rw',
            self::TRA => 'https://www.tra.go.tz',
            self::FIRS => 'https://www.firs.gov.ng',
            self::SARS => 'https://www.sars.gov.za',
            self::GRA => 'https://www.gra.gov.gh',
            self::NIBSS => 'https://www.nibss-plc.com.ng',
            self::GHIPSS => 'https://www.ghipss.net',
            self::EAC => 'https://www.eac.int',
            self::SADC => 'https://www.sadc.int',
            self::ECOWAS => 'https://www.ecowas.int',
            self::COMESA => 'https://www.comesa.int',
            self::AFCFTA => 'https://www.afcfta.org',
            default => 'https://example.com',
        };
    }

    /**
     * Get all authorities for a specific country.
     *
     * @return array<self>
     */
    public static function forCountry(string $countryCode): array
    {
        $countryCode = strtoupper($countryCode);

        return array_filter(self::cases(), function (self $authority) use ($countryCode) {
            $authCountry = $authority->countryCode();
            // Handle multi-country authorities
            if (in_array($authCountry, ['XOF', 'XAF', 'EAC', 'SADC', 'ECOWAS', 'COMESA', 'IGAD', 'ECCAS', 'AMU', 'CEN_SAD', 'AFCFTA'], true)) {
                // Check if country is member
                $members = self::getRegionalMembers($authCountry);
                return in_array($countryCode, $members, true);
            }
            return $authCountry === $countryCode;
        });
    }

    /**
     * Get member countries for regional bodies.
     *
     * @return array<string>
     */
    private static function getRegionalMembers(string $bodyCode): array
    {
        return match ($bodyCode) {
            'XOF' => ['BJ', 'BF', 'CI', 'GW', 'ML', 'NE', 'SN', 'TG'],
            'XAF' => ['CM', 'CF', 'TD', 'CG', 'GQ', 'GA'],
            'EAC' => ['KE', 'UG', 'TZ', 'RW', 'BI', 'SS', 'CD', 'SO'],
            'SADC' => ['ZA', 'BW', 'LS', 'NA', 'SZ', 'ZM', 'ZW', 'MW', 'MZ', 'MU', 'SC'],
            'ECOWAS' => ['NG', 'GH', 'CI', 'SN', 'BF', 'ML', 'NE', 'TG', 'BJ', 'GW', 'CV', 'SL', 'LR', 'GM', 'GN'],
            'COMESA' => ['EG', 'LY', 'SD', 'ET', 'ER', 'DJ', 'SO', 'KE', 'UG', 'TZ', 'RW', 'BI', 'MW', 'ZM', 'ZW', 'MZ', 'MU', 'SC', 'KM'],
            'IGAD' => ['DJ', 'ER', 'ET', 'KE', 'SO', 'SS', 'SD', 'UG'],
            'ECCAS' => ['AO', 'CF', 'TD', 'CG', 'GQ', 'GA', 'CD', 'ST'],
            'AMU' => ['MA', 'DZ', 'TN', 'LY', 'MR'],
            'CEN_SAD' => ['EG', 'LY', 'SD', 'TD', 'NE', 'ML', 'MR', 'DZ', 'TN', 'MA', 'ER', 'DJ', 'SO', 'CF', 'TD', 'NE', 'ML'],
            'AFCFTA' => ['DZ', 'AO', 'BJ', 'BW', 'BF', 'BI', 'CV', 'CM', 'CF', 'TD', 'KM', 'CG', 'CI', 'CD', 'DJ', 'EG', 'GQ', 'ER', 'SZ', 'ET', 'GA', 'GM', 'GH', 'GN', 'GW', 'KE', 'LS', 'LR', 'LY', 'MG', 'MW', 'ML', 'MR', 'MU', 'MA', 'MZ', 'NA', 'NE', 'NG', 'RW', 'ST', 'SN', 'SC', 'SL', 'SO', 'ZA', 'SS', 'SD', 'TZ', 'TG', 'TN', 'UG', 'ZM', 'ZW'],
            default => [],
        };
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