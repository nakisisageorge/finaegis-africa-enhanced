import React, { useState, useCallback, useMemo } from 'react'
import ReactFlow, {
  Node,
  Edge,
  Background,
  Controls,
  MiniMap,
  Panel,
  useNodesState,
  useEdgesState,
  addEdge,
  Connection,
  NodeTypes,
  EdgeTypes,
  Handle,
  Position,
} from 'reactflow'
import 'reactflow/dist/style.css'
import { ZoomIn, Search, Layers, LayoutDashboard, GitBranch, Server, Zap, Shield, Network, Monitor, Code, Box, Github } from 'lucide-react'
import './styles.css'

// Node data types
interface DomainNodeData {
  label: string
  description: string
  category: 'core' | 'financial' | 'ai' | 'infrastructure' | 'african' | 'new'
  status: 'stable' | 'enhanced' | 'new'
  docsUrl?: string
  githubUrl?: string
}

type DomainNode = Node<DomainNodeData, 'domain'>

// View configurations
const VIEWS = [
  { id: 'overview', name: 'Domain Overview', icon: LayoutDashboard, description: 'All 65 bounded contexts' },
  { id: 'event-flow', name: 'Event Flow', icon: GitBranch, description: 'Event sourcing & projections' },
  { id: 'cqrs', name: 'CQRS Commands/Queries', icon: Code, description: 'Command & Query separation' },
  { id: 'sagas', name: 'Saga Workflows', icon: Zap, description: 'Multi-step transactions' },
  { id: 'mcp', name: 'MCP Tool Graph', icon: Server, description: '24 MCP tools (14+10)' },
  { id: 'mobile-money', name: 'Mobile Money Network', icon: Network, description: '18+ providers, 30+ countries' },
  { id: 'regulatory', name: 'Regulatory Adapters', icon: Shield, description: '50+ African regulators' },
  { id: 'deployment', name: 'Deployment Topology', icon: Monitor, description: 'K8s, Redis, MySQL, Soketi' },
] as const

// Sample domain data
const DOMAINS = [
  // Core domains
  { id: 'account', label: 'Account', category: 'core', description: 'Multi-asset accounts with event-sourced balances', status: 'stable' },
  { id: 'user', label: 'User', category: 'core', description: 'User management, authentication, profiles', status: 'stable' },
  { id: 'shared', label: 'Shared', category: 'core', description: 'Shared kernel, value objects, base classes', status: 'stable' },
  { id: 'compliance', label: 'Compliance', category: 'core', description: 'KYC, AML, SAR/CTR reporting', status: 'enhanced' },
  { id: 'treasury', label: 'Treasury', category: 'financial', description: 'Portfolio management, cash allocation', status: 'stable' },
  { id: 'lending', label: 'Lending', category: 'financial', description: 'P2P loans, credit scoring, risk assessment', status: 'stable' },
  { id: 'governance', label: 'Governance', category: 'core', description: 'Proposals, voting, asset-weighted strategies', status: 'stable' },
  { id: 'fraud', label: 'Fraud', category: 'core', description: 'Rule-based, behavioral, statistical fraud checks', status: 'stable' },
  { id: 'multitenancy', label: 'Multi-tenancy', category: 'infrastructure', description: 'Team-based data isolation with stancl/tenancy', status: 'stable' },
  
  // Financial domains
  { id: 'exchange', label: 'Exchange', category: 'financial', description: 'Trading engine, order matching, liquidity pools', status: 'stable' },
  { id: 'stablecoin', label: 'Stablecoin', category: 'financial', description: 'Minting, burning, collateralized liquidation', status: 'stable' },
  { id: 'wallet', label: 'Wallet', category: 'financial', description: 'Non-custodial sends, hardware wallet integration', status: 'stable' },
  { id: 'basket', label: 'Basket (GCU)', category: 'financial', description: 'Multi-currency basket with governance', status: 'stable' },
  { id: 'crosschain', label: 'Cross-chain/DeFi', category: 'financial', description: 'Bridge protocols, DEX aggregation, DeFi', status: 'stable' },
  { id: 'asset', label: 'Asset', category: 'financial', description: '33 currencies (10 global + 23 African)', status: 'enhanced' },
  { id: 'payment', label: 'Payment', category: 'financial', description: 'Orchestration, HyperSwitch, x402, MPP', status: 'stable' },
  
  // Mobile wallet domains
  { id: 'mobile', label: 'Mobile', category: 'financial', description: 'Device management, biometrics, push notifications', status: 'stable' },
  { id: 'mobilepayment', label: 'Mobile Payment', category: 'financial', description: 'Payment intents, activity feed, receipts (USDC/USDT)', status: 'stable' },
  { id: 'fiatramp', label: 'Fiat Ramp', category: 'financial', description: 'Bridge.xyz adapter for bank transfers', status: 'stable' },
  { id: 'subscriptions', label: 'Subscriptions', category: 'financial', description: 'App Store/Play Store IAP verification', status: 'stable' },
  { id: 'cardissuance', label: 'Card Issuance', category: 'financial', description: 'Marqeta, FinCard adapters, JIT funding', status: 'stable' },
  { id: 'privacy', label: 'Privacy', category: 'financial', description: 'ZK KYC, Merkle proofs, RAILGUN', status: 'stable' },
  { id: 'gasrelayer', label: 'Gas Relayer', category: 'financial', description: 'ERC-4337 meta-transactions', status: 'stable' },
  { id: 'trustcert', label: 'TrustCert', category: 'financial', description: 'W3C verifiable credentials', status: 'stable' },
  { id: 'rewards', label: 'Rewards', category: 'financial', description: 'Quests, XP, levels, points shop', status: 'stable' },
  { id: 'keymanagement', label: 'Key Management', category: 'financial', description: 'Shamir secret sharing, HSM integration', status: 'stable' },
  
  // Standards domains
  { id: 'iso20022', label: 'ISO 20022', category: 'financial', description: 'Message standards for payments', status: 'stable' },
  { id: 'iso8583', label: 'ISO 8583', category: 'financial', description: 'Card message standards', status: 'stable' },
  { id: 'swift', label: 'SWIFT', category: 'financial', description: 'SWIFT message formatting', status: 'stable' },
  { id: 'openbanking', label: 'Open Banking', category: 'financial', description: 'Open Banking API standards', status: 'stable' },
  { id: 'sepa', label: 'SEPA', category: 'financial', description: 'SEPA payment standards', status: 'stable' },
  { id: 'uspaymentrails', label: 'US Payment Rails', category: 'financial', description: 'ACH, Fedwire, RTP standards', status: 'stable' },
  { id: 'interledger', label: 'Interledger', category: 'financial', description: 'ILP protocol implementation', status: 'stable' },
  { id: 'ledger', label: 'Ledger', category: 'core', description: 'Double-entry event-sourced ledger', status: 'stable' },
  { id: 'microfinance', label: 'Microfinance', category: 'financial', description: 'Group lending, savings, micro-insurance', status: 'stable' },
  
  // AI & Agent domains
  { id: 'ai', label: 'AI', category: 'ai', description: 'Internal tool registry, agent workflows', status: 'stable' },
  { id: 'agentprotocol', label: 'Agent Protocol', category: 'ai', description: 'Agent-to-agent messaging, DIDs, escrow', status: 'stable' },
  { id: 'mcp', label: 'MCP', category: 'ai', description: 'MCP server with 14 tools (@finaegis/mcp)', status: 'enhanced' },
  { id: 'x402', label: 'x402', category: 'ai', description: 'HTTP 402 micropayments in USDC', status: 'stable' },
  { id: 'machinepay', label: 'Machine Pay', category: 'ai', description: 'MPP with Stripe, Tempo, Lightning, Card', status: 'stable' },
  { id: 'regtech', label: 'RegTech', category: 'ai', description: 'MiFID II, MiCA, Travel Rule adapters', status: 'enhanced' },
  { id: 'hybridencryption', label: 'Hybrid Encryption', category: 'ai', description: 'X25519/Ed25519 with hash-based layer', status: 'stable' },
  { id: 'monitoring', label: 'Monitoring', category: 'infrastructure', description: 'OpenTelemetry, Prometheus, health checks', status: 'stable' },
  { id: 'batch', label: 'Batch', category: 'infrastructure', description: 'Batch processing framework', status: 'stable' },
  
  // NEW: African domains
  { id: 'africanmobilemoney', label: 'African Mobile Money', category: 'new', description: '18+ providers, 30+ countries, 16 txn types', status: 'new' },
  { id: 'africancompliance', label: 'African Compliance', category: 'new', description: '50+ regulators, KYC tiers 0-4, sanctions', status: 'new' },
  { id: 'benchmarkregression', label: 'Benchmark Regression', category: 'new', description: 'SQLite storage, 7 categories, 5% threshold', status: 'new' },
  { id: 'architectureviz', label: 'Architecture Viz', category: 'new', description: 'React Flow, 8 views, 80+ nodes', status: 'new' },
]

// Generate edges based on domain dependencies
const generateEdges = (domains: typeof DOMAINS): Edge[] => {
  const edges: Edge[] = []
  const domainMap = new Map(domains.map(d => [d.id, d]))
  
  // Core dependencies
  const coreDeps = ['shared', 'account', 'user', 'ledger', 'compliance', 'multitenancy']
  coreDeps.forEach(id => {
    const domain = domainMap.get(id)
    if (domain) {
      edges.push({
        id: `edge-${id}-core`,
        source: id,
        target: 'account',
        type: 'smoothstep',
        style: { stroke: '#64748b', strokeWidth: 1, opacity: 0.5 },
        animated: false,
      })
    }
  })
  
  // Financial domains depend on core
  const financialDomains = ['exchange', 'stablecoin', 'wallet', 'basket', 'crosschain', 'asset', 'payment', 'ledger', 'treasury', 'lending', 'microfinance']
  financialDomains.forEach(id => {
    const domain = domainMap.get(id)
    if (domain) {
      edges.push({
        id: `edge-${id}-account`,
        source: 'account',
        target: id,
        type: 'smoothstep',
        style: { stroke: '#3b82f6', strokeWidth: 1.5, opacity: 0.6 },
        animated: true,
      })
    }
  })
  
  // Mobile domains depend on wallet
  const mobileDomains = ['mobile', 'mobilepayment', 'fiatramp', 'subscriptions', 'cardissuance', 'wallet']
  mobileDomains.forEach(id => {
    if (id !== 'wallet') {
      edges.push({
        id: `edge-wallet-${id}`,
        source: 'wallet',
        target: id,
        type: 'smoothstep',
        style: { stroke: '#8b5cf6', strokeWidth: 1.5, opacity: 0.6 },
        animated: true,
      })
    }
  })
  
  // AI domains depend on MCP
  edges.push({
    id: 'edge-mcp-ai',
    source: 'mcp',
    target: 'ai',
    type: 'smoothstep',
    style: { stroke: '#ec4899', strokeWidth: 1.5, opacity: 0.6 },
    animated: true,
  })
  edges.push({
    id: 'edge-mcp-agentprotocol',
    source: 'mcp',
    target: 'agentprotocol',
    type: 'smoothstep',
    style: { stroke: '#ec4899', strokeWidth: 1.5, opacity: 0.6 },
    animated: true,
  })
  
  // African domains
  edges.push({
    id: 'edge-african-asset',
    source: 'asset',
    target: 'africanmobilemoney',
    type: 'smoothstep',
    style: { stroke: '#10b981', strokeWidth: 2, opacity: 0.8 },
    animated: true,
  })
  edges.push({
    id: 'edge-african-compliance',
    source: 'compliance',
    target: 'africancompliance',
    type: 'smoothstep',
    style: { stroke: '#10b981', strokeWidth: 2, opacity: 0.8 },
    animated: true,
  })
  edges.push({
    id: 'edge-african-mobilepayment',
    source: 'mobilepayment',
    target: 'africanmobilemoney',
    type: 'smoothstep',
    style: { stroke: '#10b981', strokeWidth: 2, opacity: 0.8 },
    animated: true,
  })
  edges.push({
    id: 'edge-benchmark-monitoring',
    source: 'monitoring',
    target: 'benchmarkregression',
    type: 'smoothstep',
    style: { stroke: '#f59e0b', strokeWidth: 2, opacity: 0.8 },
    animated: true,
  })
  edges.push({
    id: 'edge-viz-all',
    source: 'architectureviz',
    target: 'account',
    type: 'smoothstep',
    style: { stroke: '#f59e0b', strokeWidth: 1, opacity: 0.4, strokeDasharray: '5,5' },
    animated: false,
  })
  
  return edges
}

const initialNodes = DOMAINS.map((domain, index) => {
  const cols = 12
  const col = index % cols
  const row = Math.floor(index / cols)
  return {
    id: domain.id,
    type: 'domain',
    position: { x: 150 + col * 220, y: 100 + row * 140 },
    data: {
      label: domain.label,
      description: domain.description,
      category: domain.category,
      status: domain.status,
    },
  } as DomainNode
})

const initialEdges = generateEdges(DOMAINS)

const categoryColors = {
  core: { bg: '#1e293b', border: '#3b82f6', text: '#e2e8f0' },
  financial: { bg: '#0f172a', border: '#10b981', text: '#e2e8f0' },
  ai: { bg: '#1e1b4b', border: '#8b5cf6', text: '#e2e8f0' },
  infrastructure: { bg: '#1e293b', border: '#64748b', text: '#e2e8f0' },
  african: { bg: '#052e16', border: '#10b981', text: '#e2e8f0' },
  new: { bg: '#1e3a5f', border: '#f59e0b', text: '#e2e8f0' },
}

const statusBadges = {
  stable: { bg: '#052e16', text: '#10b981', label: 'Stable' },
  enhanced: { bg: '#1e3a5f', text: '#f59e0b', label: 'Enhanced' },
  new: { bg: '#3b82f6', text: '#ffffff', label: 'New' },
}

const CategoryLegend = () => (
  <div className="legend">
    <h4>Domain Categories</h4>
    <div className="legend-items">
      {Object.entries(categoryColors).map(([key, colors]) => (
        <div key={key} className="legend-item">
          <span className="legend-color" style={{ background: colors.border }} />
          <span className="legend-label">{key.charAt(0).toUpperCase() + key.slice(1)}</span>
        </div>
      ))}
    </div>
  </div>
)

const StatusLegend = () => (
  <div className="legend">
    <h4>Status</h4>
    <div className="legend-items">
      {Object.entries(statusBadges).map(([key, badge]) => (
        <div key={key} className="legend-item">
          <span className="legend-color" style={{ background: badge.bg }} />
          <span className="legend-label">{badge.label}</span>
        </div>
      ))}
    </div>
  </div>
)

const DomainNode = ({ data }: { data: DomainNodeData }) => {
  const colors = categoryColors[data.category]
  const status = statusBadges[data.status]
  
  return (
    <div className="domain-node" style={{ background: colors.bg, borderColor: colors.border }}>
      <div className="node-header">
        <h3 className="node-label" style={{ color: colors.text }}>{data.label}</h3>
        <span className="node-status" style={{ background: status.bg, color: status.text }}>
          {status.label}
        </span>
      </div>
      <p className="node-description" style={{ color: colors.text }}>{data.description}</p>
      <div className="node-category" style={{ borderColor: colors.border }}>
        {data.category.charAt(0).toUpperCase() + data.category.slice(1)}
      </div>
      <Handle type="source" position={Position.Right} className="custom-handle" />
      <Handle type="target" position={Position.Left} className="custom-handle" />
    </div>
  )
}

const customNodeTypes: NodeTypes = {
  domain: DomainNode,
}

const customEdgeTypes: EdgeTypes = {
  smoothstep: ({ id, source, target, sourceHandle, targetHandle, style, ...rest }) => (
    <Edge
      id={id}
      source={source}
      target={target}
      sourceHandle={sourceHandle}
      targetHandle={targetHandle}
      type="smoothstep"
      style={{ ...style, strokeWidth: style?.strokeWidth || 1.5 }}
      {...rest}
    />
  ),
}

export default function App() {
  const [nodes, setNodes, onNodesChange] = useNodesState(initialNodes)
  const [edges, setEdges, onEdgesChange] = useEdgesState(initialEdges)
  const [view, setView] = useState<typeof VIEWS[0]['id']>('overview')
  const [search, setSearch] = useState('')
  const [showLegend, setShowLegend] = useState(true)
  const [showMiniMap, setShowMiniMap] = useState(true)
  const [fitView, setFitView] = useState(false)

  const onConnect = useCallback((params: Connection) => {
    setEdges((eds) => addEdge(params, eds))
  }, [setEdges])

  const filteredNodes = useMemo(() => {
    if (!search) return nodes
    return nodes.filter(node => 
      node.data.label.toLowerCase().includes(search.toLowerCase()) ||
      node.data.description.toLowerCase().includes(search.toLowerCase()) ||
      node.data.category.includes(search.toLowerCase())
    )
  }, [nodes, search])

  return (
    <div className="app">
      <header className="header">
        <div className="header-left">
          <div className="logo">
            <Box className="logo-icon" />
            <span className="logo-text">FinAegis Africa Enhanced</span>
            <span className="version-badge">v1.0.0</span>
          </div>
          <nav className="view-tabs">
            {VIEWS.map(v => (
              <button
                key={v.id}
                className={`view-tab ${view === v.id ? 'active' : ''}`}
                onClick={() => setView(v.id)}
                title={v.description}
              >
                <v.icon className="tab-icon" />
                <span>{v.name}</span>
              </button>
            ))}
          </nav>
        </div>
        <div className="header-right">
          <div className="search-box">
            <Search className="search-icon" />
            <input
              type="text"
              placeholder="Search domains..."
              value={search}
              onChange={(e) => setSearch(e.target.value)}
            />
          </div>
          <div className="header-actions">
            <button className="icon-btn" onClick={() => setShowLegend(!showLegend)} title="Toggle Legend">
              <Layers />
            </button>
            <button className="icon-btn" onClick={() => setShowMiniMap(!showMiniMap)} title="Toggle MiniMap">
              <LayoutDashboard />
            </button>
            <button className="icon-btn" onClick={() => setFitView(true)} title="Fit View">
              <ZoomIn />
            </button>
            <a href="https://github.com/nakisisageorge/finaegis-africa-enhanced" target="_blank" rel="noopener noreferrer" className="github-link" title="GitHub Repository">
              <Github />
            </a>
          </div>
        </div>
      </header>

      <main className="main">
        <ReactFlow
          nodes={filteredNodes}
          edges={edges}
          onNodesChange={onNodesChange}
          onEdgesChange={onEdgesChange}
          onConnect={onConnect}
          nodeTypes={customNodeTypes}
          edgeTypes={customEdgeTypes}
          fitView={fitView}
          onFitViewChange={() => setFitView(false)}
          attributionPosition="bottom-right"
        >
          <Background color="#0f172a" gap={20} />
          {showMiniMap && <MiniMap nodeColor={(node) => categoryColors[node.data.category as keyof typeof categoryColors]?.border || '#64748b'} />}
          <Controls />
        </ReactFlow>

        {showLegend && (
          <Panel position="bottom-left" className="legend-panel">
            <CategoryLegend />
            <StatusLegend />
          </Panel>
        )}

        <Panel position="bottom-right" className="info-panel">
          <h4>Selected Domain</h4>
          <p className="info-text">Click a domain node to see details</p>
        </Panel>
      </main>

      <footer className="footer">
        <p>FinAegis Africa Enhanced — Open-source core banking platform with African financial ecosystem support</p>
        <p>Mode B: Substantial Enhancement Fork | Original: FinAegis Core Banking Platform (Apache-2.0) | Enhanced by: George Nakisisa / GICT Africa Technologies</p>
      </footer>
    </div>
  )
}