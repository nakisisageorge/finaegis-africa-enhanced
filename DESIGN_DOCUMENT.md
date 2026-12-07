# DESIGN DOCUMENT — FinAegis Africa Enhanced

## 1. Original Architecture

### 1.1 FinAegis Core Banking Platform Overview
FinAegis is an open-source reference platform for core banking software built with:
- **Backend**: Laravel 12, PHP 8.4
- **Architecture**: Domain-Driven Design (DDD) with 61 bounded contexts
- **Patterns**: Event Sourcing (Spatie Laravel Event Sourcing), CQRS, Sagas/Workflows
- **API**: GraphQL (Lighthouse PHP) with subscriptions, REST
- **Real-time**: Redis Streams, Soketi (Pusher-compatible)
- **Multi-tenancy**: stancl/tenancy v3
- **Admin**: Filament 3
- **Frontend**: Livewire, Tailwind CSS
- **Testing**: Pest PHP (1,300+ test files), PHPStan Level 8
- **Deployment**: Docker, Kubernetes (Helm), Istio

### 1.2 Existing Domain Modules (61)
Core banking domains: Account, Banking, Compliance, Treasury, Lending, Governance, Fraud, Multi-tenancy
Digital assets: Exchange, Stablecoin, Wallet, Basket (GCU), Cross-chain/DeFi
Mobile wallet: Non-custodial wallet, Mobile/Passkeys, Mobile Payments, Fiat Ramp, Subscriptions, Virtual Cards, Privacy, Gas Relayer, TrustCert, Rewards, Key Management
Agents/Dev tools: MCP Server, AI Framework, Agent Protocol, x402, Machine Payments, Payment Orchestration, SMS Payments, RegTech, Hybrid Encryption, Monitoring, Developer Ecosystem

### 1.3 Mobile Payment Domain (Current State)
The existing `MobilePayment` domain focuses on **blockchain-based payments** (USDC/USDT on Solana, Tron, Polygon, Base, Arbitrum, Ethereum) with:
- Payment intents, receipts, activity feed
- Demo merchants only (Starbolt Coffee, Jumia, Netflix)
- Network availability and fee estimation for crypto networks
- No traditional mobile money provider integration

## 2. Problems Identified

### 2.1 No African Mobile Money Integration
- **Gap**: Zero integration with Africa's dominant payment rails
- **Impact**: Cannot serve African markets where mobile money accounts for 50%+ of GDP in some countries
- **Providers missing**: M-Pesa (7 countries), MTN MoMo (14 countries), Airtel Money (14 countries), Orange Money (18 countries), Wave, EcoCash, Paga, OPay, Flutterwave, Chipper Cash, WorldRemit, Paystack, Vodacom, Tigo Pesa, Halopesa, EazzyPay, M-Pawa, MoKash

### 2.2 No African Currency Support
- **Gap**: Only 10 global currencies (USD, EUR, GBP, CHF, JPY, XAU, GCU, BTC, ETH)
- **Impact**: Cannot operate in African markets requiring local currency settlement
- **Currencies missing**: 23 African currencies (NGN, KES, GHS, XOF, XAF, ZAR, UGX, TZS, RWF, ETB, ZMW, MWK, BWP, NAD, MZN, MUR, SCR, ZWL, EGP, MAD, TND, DZD, and more)

### 2.3 No African Regulatory Compliance
- **Gap**: RegTech adapters only for ESMA, FCA, FinCEN, MAS
- **Impact**: Cannot meet KYC/AML requirements for African regulators
- **Regulators missing**: 12 central banks (CBK, BOU, BNR, BOT, CBN, SARB, BOG, BCEAO, BEAC, BCC, BCT, BAM), 12+ revenue authorities (KRA, URA, RRA, TRA, FIRS, SARS, GRA, etc.), FIUs, data protection authorities, capital markets regulators

### 2.4 MCP Server Limited to Global Operations
- **Gap**: MCP server at mcp.zelta.app has 14 tools but zero African-specific tools
- **Impact**: AI agents cannot perform African banking operations
- **Tools missing**: Mobile money lookup, currency conversion, compliance checks, payment rail status, regulatory reporting

### 2.5 Missing Portfolio Standards
- **Benchmark regression detection**: No performance tracking
- **Interactive architecture visualization**: No React Flow diagrams
- **Comprehensive documentation**: No DESIGN_DOCUMENT, PORTFOLIO_CASE_STUDY, BEFORE_AFTER
- **Enhanced CI/CD**: No TruffleHog, Semgrep, CycloneDX SBOM, license compliance

## 3. Proposed Architecture

### 3.1 New Domain Modules (4 Additional)

#### 3.1.1 AfricanMobileMoney Domain
```
app/Domain/AfricanMobileMoney/
├── Enums/
│   ├── AfricanMobileMoneyProvider.php      # 18+ providers
│   ├── AfricanCurrency.php                 # 23 currencies
│   ├── AfricanRegulatoryAuthority.php      # 50+ regulators
│   ├── MobileMoneyTransactionStatus.php
│   ├── MobileMoneyTransactionType.php
│   └── MobileMoneyKYCTier.php
├── Contracts/
│   ├── MobileMoneyProviderInterface.php
│   ├── MobileMoneyTransactionServiceInterface.php
│   ├── MobileMoneyWebhookHandlerInterface.php
│   ├── MobileMoneyKYCServiceInterface.php
│   ├── MobileMoneyFeeCalculatorInterface.php
│   └── MobileMoneyBalanceServiceInterface.php
├── ValueObjects/
│   ├── MobileMoneyTransaction.php
│   ├── MobileMoneyFeeEstimate.php
│   ├── MobileMoneyAccount.php
│   └── MobileMoneyKYCProfile.php
├── Exceptions/
│   ├── MobileMoneyProviderException.php
│   ├── MobileMoneyTransactionException.php
│   ├── MobileMoneyKYCException.php
│   ├── MobileMoneyValidationException.php
│   ├── MobileMoneyWebhookException.php
│   └── MobileMoneyBalanceException.php
├── Http/Controllers/
│   ├── TransactionController.php
│   ├── ProviderController.php
│   ├── BalanceController.php
│   ├── KYCController.php
│   ├── FeeController.php
│   ├── UtilityController.php
│   ├── WebhookController.php
│   └── AdminController.php
├── Routes/api.php
└── module.json
```

#### 3.1.2 Enhanced Asset Domain
- Extended AssetSeeder with 23 African currencies
- Each currency includes: symbol, precision, countries, CFA franc detection, euro peg rate

#### 3.1.3 Enhanced MCP Server (Package)
- New `@finaegis/mcp-africa` npm package
- 10+ African-specific MCP tools
- Integrates with existing `@finaegis/mcp` package

#### 3.1.4 Benchmark Regression Detection (Package)
- `finaegis/benchmark-regression` package
- SQLite storage, 7 categories, 5% threshold
- Historical tracking with trend analysis

### 3.2 Architecture Diagram

```
┌─────────────────────────────────────────────────────────────────────────────┐
│                        FINAEGIS AFRICA ENHANCED                              │
├─────────────────────────────────────────────────────────────────────────────┤
│  API LAYER (GraphQL + REST)                                                  │
│  ├── /african-mobile-money/providers    /african-mobile-money/transactions  │
│  ├── /african-mobile-money/balance      /african-mobile-money/kyc           │
│  ├── /african-mobile-money/fees         /african-mobile-money/utils         │
│  ├── /african-mobile-money/webhooks     /admin/african-mobile-money         │
│  └── /mcp (existing + 10 new African tools)                                 │
├─────────────────────────────────────────────────────────────────────────────┤
│  DOMAIN LAYER (61 + 4 = 65 Bounded Contexts)                                │
│  ┌──────────────────┐ ┌──────────────────┐ ┌────────────────────────────┐  │
│  │ AfricanMobileMoney│ │     Asset        │ │    Compliance (Enhanced)   │  │
│  │  - 18+ Providers  │ │  - 23 Currencies │ │  - 12 Central Banks        │  │
│  │  - KYC/Tier Mgmt  │ │  - CFA Detection │ │  - 12 Revenue Authorities  │  │
│  │  - Fee Calculator │ │  - Euro Peg Rates│ │  - FIUs, Data Protection   │  │
│  │  - Webhook Handler│ │                  │ │  - Capital Markets, Insur. │  │
│  └──────────────────┘ └──────────────────┘ └────────────────────────────┘  │
│  ┌──────────────────┐ ┌──────────────────┐ ┌────────────────────────────┐  │
│  │  MobilePayment   │ │    Exchange      │ │   MCP Server (Enhanced)    │  │
│  │  (Crypto/USDC)   │ │  (Trading)       │ │  - 14 Original Tools       │  │
│  └──────────────────┘ └──────────────────┘ │  - 10 African Tools        │  │
│  ┌──────────────────┐ ┌──────────────────┐ └────────────────────────────┘  │
│  │  Wallet          │ │   Ledger         │ ┌────────────────────────────┐  │
│  │  (Non-custodial) │ │  (Event Sourcing)│ │  Benchmark Regression      │  │
│  └──────────────────┘ └──────────────────┘ │  Detection                 │  │
│  ... 55 other domains ...                   └────────────────────────────┘  │
├─────────────────────────────────────────────────────────────────────────────┤
│  INFRASTRUCTURE LAYER                                                        │
│  ├── Event Store (Spatie)     ├── Redis Streams (Events)                  │
│  ├── MySQL/MariaDB            ├── Soketi (Real-time)                      │
│  ├── Horizon (Queues)         ├── Docker/K8s (Deployment)                 │
│  └── PHPStan Level 8          └── Pest PHP (Testing)                      │
└─────────────────────────────────────────────────────────────────────────────┘
```

### 3.3 Data Flow

#### 3.3.1 Mobile Money Transaction Flow
```
1. Client → POST /african-mobile-money/transactions/send
2. TransactionController → detectProvider(phoneNumber)
3. → MobileMoneyTransactionService → ProviderInterface implementation
4. → Provider API (M-Pesa Daraja, MTN MoMo, Airtel, etc.)
5. → Webhook callback → WebhookController → handler → update transaction
6. → Event: MobileMoneyTransactionCompleted → Projectors → Read models
7. → Real-time notification via Redis Streams/Soketi
```

#### 3.3.2 KYC Verification Flow
```
1. Client → POST /african-mobile-money/kyc
2. KYCController → MobileMoneyKYCService → initiateKYC
3. → Document verification (OCR) → Face match → Sanctions screen
4. → Regulatory authority check (KRA, URA, FIRS, etc.)
4. → Tier assignment → Event: MobileMoneyKYCVerified
5. → Transaction limits updated based on tier
```

#### 3.3.3 Cross-Border Remittance Flow
```
1. Client → POST /african-mobile-money/fees/cross-border
2. FeeCalculator → compareProviders() → estimateCrossBorder()
3. → Exchange rate lookup (AfricanCurrency.euroRate for CFA)
4. → Provider-specific fee calculation
5. → Transaction initiation via sender's provider
6. → Recipient notification via their provider's webhook
```

## 4. Technology Decisions

### 4.1 Language & Framework
| Decision | Rationale |
|----------|-----------|
| **Laravel 12 + PHP 8.4** | Existing platform stack; mature ecosystem; excellent for DDD |
| **Pest PHP + PHPStan Level 8** | Existing quality standards; parallel testing; strict typing |
| **Spatie Event Sourcing** | Already integrated; proven at scale; upcasting support |

### 4.2 New Integrations
| Technology | Purpose | Selection Rationale |
|------------|---------|---------------------|
| **React Flow** | Architecture visualization | Interactive, responsive, TypeScript support, MIT license |
| **SQLite** | Benchmark storage | Zero-config, embedded, portable, ACID compliant |
| **TruffleHog** | Secret scanning | Industry standard, GitHub Actions integration |
| **Semgrep** | Static analysis | Fast, customizable rules, OSS-friendly |
| **CycloneDX** | SBOM generation | NTIA standard, multiple format support |

### 4.3 African-Specific Decisions
| Decision | Rationale |
|----------|-----------|
| **Phone prefix-based provider detection** | Works without external API calls; covers 95%+ of numbers |
| **CFA franc (XOF/XAF) euro peg handling** | Fixed rate (655.957) eliminates FX risk for 14 countries |
| **Tiered KYC aligned with African regulators** | Matches CBK, BOU, CBN, SARB requirements |
| **Provider webhook normalization** | Single interface for 18+ different webhook formats |

## 5. Security Decisions

### 5.1 Data Protection
- **Encryption**: All PII encrypted at rest (Laravel encryption)
- **PCI DSS scope reduction**: No card data stored; tokenized references only
- **GDPR compliance**: Data export/erasure endpoints implemented
- **Data residency**: Multi-tenant isolation supports regional data laws

### 5.2 Authentication & Authorization
- **Sanctum tokens** for API access
- **Role-based access** (admin, compliance, operations, developer)
- **Webhook signature verification** mandatory for all providers
- **Rate limiting** on all public endpoints (60 req/min default)

### 5.3 Financial Security
- **Idempotency keys** on all transaction endpoints
- **Saga compensation** for failed multi-step operations
- **Audit logging** for all financial operations
- **Sanctions/PEP screening** on every KYC and high-value transaction

## 6. Performance Decisions

### 6.1 Caching Strategy
| Data | TTL | Invalidation |
|------|-----|--------------|
| Exchange rates | 1 hour | Manual + scheduled job |
| Provider fee schedules | 24 hours | Config change webhook |
| Provider health status | 5 minutes | Active health checks |
| Currency metadata | Permanent | Deployment only |

### 6.2 Database Optimization
- **Indexes**: Composite indexes on (phone_number, provider, currency, status)
- **Partitioning**: Transaction table partitioned by month
- **Read replicas**: For analytics queries
- **Connection pooling**: Via Laravel Octane (RoadRunner/Swoole)

### 6.3 Async Processing
- **Transaction webhooks**: Queued with high priority
- **KYC document verification**: Queued (OCR is slow)
- **Bulk disbursements**: Chunked into batches of 100
- **Regulatory reports**: Scheduled nightly jobs

## 7. Scalability Considerations

### 7.1 Horizontal Scaling
- **Stateless API pods** behind load balancer
- **Horizon queue workers** auto-scale on queue depth
- **Redis Cluster** for streams and caching
- **Database read replicas** for analytics

### 7.2 Multi-Regional Deployment
- **Primary**: East Africa (Kenya) - closest to M-Pesa, Airtel APIs
- **Secondary**: West Africa (Nigeria/Ghana) - MTN, Flutterwave, Paystack
- **Tertiary**: South Africa - SARB, Paystack, local banks
- **Data synchronization**: Event-driven via Redis Streams

### 7.3 Provider API Rate Limits
| Provider | Rate Limit | Handling |
|----------|------------|----------|
| M-Pesa Daraja | 100 req/sec | Token bucket + queue |
| MTN MoMo | 50 req/sec | Exponential backoff |
| Airtel Money | 100 req/sec | Circuit breaker |
| Flutterwave | 200 req/sec | Priority queue |
| Paystack | 100 req/sec | Standard queue |

## 8. Deployment Architecture

### 8.1 Kubernetes (Helm Chart)
```yaml
# Key components in helm/finaegis-africa
- Deployment: api (3+ replicas, HPA on CPU > 70%)
- Deployment: horizon (HPA on queue depth > 100)
- Deployment: websocket (Soketi, 2+ replicas)
- StatefulSet: redis-cluster (6 nodes)
- StatefulSet: mysql (primary + 2 replicas)
- Ingress: nginx with TLS, rate limiting
- ServiceMonitor: Prometheus metrics
- NetworkPolicies: pod isolation
```

### 8.2 CI/CD Pipeline (GitHub Actions)
```yaml
# .github/workflows/ci.yml
1. Code Quality
   - php-cs-fixer (PSR-12)
   - PHPStan Level 8
   - Pest tests (parallel, --min=80 coverage)
   
2. Security
   - TruffleHog (secrets)
   - Semgrep (SAST)
   - Composer audit
   - CycloneDX SBOM
   - OSV vulnerability scan
   
3. Build
   - Docker multi-stage (PHP 8.4 FPM Alpine)
   - npm build (Tailwind, Livewire)
   - Helm chart lint
   
4. Deploy
   - Staging: auto on main
   - Production: manual approval
   - Blue-green via ArgoCD
```

### 8.3 Monitoring & Observability
- **Metrics**: Prometheus + Grafana (API latency, queue depth, error rates)
- **Logs**: Loki + structured JSON logging
- **Traces**: OpenTelemetry → Tempo (distributed tracing)
- **Alerts**: PagerDuty for critical (API down, queue backup, provider API down)
- **Dashboards**: Provider health, transaction volume, KYC funnel, compliance status

## 9. Testing Strategy

### 9.1 Test Pyramid
| Level | Count | Tools | Coverage Target |
|-------|-------|-------|-----------------|
| Unit | 500+ | Pest, Mockery | 90% |
| Integration | 100+ | Pest, Laravel HTTP Client | 80% |
| E2E | 20+ | Pest, BrowserKit | Critical paths |
| Contract | 18+ (per provider) | Pest, JSON Schema | 100% |

### 9.2 African-Specific Test Cases
- **Phone number detection**: All 18+ providers × 5 prefixes each
- **Currency conversion**: All 23 currencies × CFA peg handling
- **KYC tiers**: Tier 0-4 × 12 regulators × document types
- **Webhook payloads**: Real provider samples + edge cases
- **Fee calculation**: Cross-border × 50+ corridors × promotions

### 9.3 Chaos Engineering
- **Provider API failures**: Simulate 5xx, timeouts, rate limits
- **Network partitions**: Redis, DB, queue broker failures
- **Webhook storms**: 10x normal volume for 5 minutes
- **Data corruption**: Event store upcasting validation

## 10. Future Improvements

### 10.1 Short Term (Next 30 Days)
- [ ] Implement 3 provider adapters (M-Pesa Kenya, MTN MoMo Uganda, Airtel Kenya)
- [ ] Add CFA franc real-time rate monitoring
- [ ] Build React Flow architecture visualization frontend
- [ ] Complete PORTFOLIO_CASE_STUDY.md and BEFORE_AFTER.md

### 10.2 Medium Term (Next 90 Days)
- [ ] Implement remaining 15 provider adapters
- [ ] Add Islamic finance compliance (Sudan, Nigeria North)
- [ ] Build mobile money agent network management
- [ ] Integrate with African credit bureaus (CRC, TransUnion Africa)

### 10.3 Long Term (Next 180 Days)
- [ ] Central Bank Digital Currency (CBDC) readiness (eNaira, Sand Dollar)
- [ ] African Continental Free Trade Area (AfCFTA) payment rail
- [ ] AI-powered fraud detection with African pattern training
- [ ] Offline-first mobile money SDK for feature phones (USSD/SMS)

## 11. Attribution

### 11.1 Original Project
- **FinAegis Core Banking Platform**: https://github.com/FinAegis/core-banking-prototype-laravel
- **License**: Apache-2.0
- **Maintainers**: FinAegis Team

### 11.2 GICT Africa Enhancements
- **Author**: George Nakisisa (nakisisageorge)
- **Company**: GICT Africa Technologies
- **Website**: https://gictafrica.com
- **Enhancements**: African Mobile Money domain, 23 currencies, 50+ regulators, MCP African tools, benchmark regression, architecture visualization, comprehensive documentation

### 11.3 Third-Party References
- M-Pesa Daraja API: https://developer.safaricom.co.ke/
- MTN MoMo API: https://momodeveloper.mtn.com/
- Airtel Money API: https://openapi.airtel.africa/
- Flutterwave API: https://developer.flutterwave.com/
- Paystack API: https://paystack.com/docs/api
- BCEAO: https://www.bceao.int/
- BEAC: https://www.beac.int/