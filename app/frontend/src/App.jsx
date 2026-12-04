import React, { useEffect, useState } from 'react';
import { api, getToken, setToken } from './api.js';
import { Icon, ToastProvider, ROLE_L, initials, useToast } from './ui.jsx';
import Dashboard from './pages/Dashboard.jsx';
import Companies from './pages/Companies.jsx';
import Crm from './pages/Crm.jsx';
import Prospect from './pages/Prospect.jsx';
import Projects from './pages/Projects.jsx';
import Finance from './pages/Finance.jsx';
import Billing from './pages/Billing.jsx';
import Accounting from './pages/Accounting.jsx';
import { People, Operations, Courses } from './pages/People.jsx';
import { Decisions, Memory } from './pages/Decisions.jsx';
import { Okr, Bi } from './pages/Strategy.jsx';
import Ai from './pages/Ai.jsx';
import Settings from './pages/Settings.jsx';
import Monitor from './pages/Monitor.jsx';
import Analytics from './pages/Analytics.jsx';
import Tutorial from './pages/Tutorial.jsx';
import Modulos from './pages/Modulos.jsx';

const NAV = [
  ['cc', 'Centro de Comando', 'home', Dashboard], ['emp', 'Empresas', 'build', Companies], ['crm', 'Comercial (CRM)', 'crm', Crm], ['prosp', 'Prospecção IA', 'ai', Prospect],
  ['proj', 'Projectos', 'proj', Projects], ['fin', 'Financeiro', 'money', Finance], ['fat', 'Faturação', 'money', Billing], ['cont', 'Contabilidade', 'chart', Accounting], ['pes', 'Pessoas', 'people', People],
  ['ops', 'Operações', 'ops', Operations], ['decisoes', 'Decisões', 'check', Decisions], ['memoria', 'Memória Corporativa', 'brain', Memory],
  ['estr', 'Estratégia', 'target', Okr], ['bi', 'Relatórios (BI)', 'chart', Bi], ['analise', 'Central de Análise', 'chart', Analytics], ['ia', 'Automação & IA', 'ai', Ai],
  ['uni', 'Universidade', 'cap', Courses], ['tut', 'Tutorial', 'play', Tutorial], ['mod', 'Módulos', 'build', Modulos], ['conf', 'Configurações', 'ops', Settings], ['mon', 'Monitorização', 'chart', Monitor],
];


// A landing envia /app/?buy=fat (ou ?register=1). Guardamos o módulo escolhido para abrir o checkout depois de entrar.
const BUY_KEYS = ['crm', 'prosp', 'proj', 'fin', 'fat', 'cont', 'pes', 'ops', 'decisoes', 'memoria', 'estr', 'bi', 'analise', 'ia', 'uni'];
const LAND = (() => {
  try {
    const q = new URLSearchParams(window.location.search);
    const buy = (q.get('buy') || '').split(',').filter((k) => BUY_KEYS.includes(k));
    if (buy.length) sessionStorage.setItem('ms_buy', JSON.stringify(buy));
    const reg = !!buy.length || q.get('register') === '1';
    if (buy.length || q.has('register')) window.history.replaceState({}, '', window.location.pathname);
    return { reg, buy: buy.length > 0 };
  } catch { return { reg: false, buy: false }; }
})();

function Login({ onLogin }) {
  const [mode, setMode] = useState(LAND.reg ? 'register' : 'login');
  const [f, setF] = useState({ username: '', password: '', companyName: '', name: '', email: '', code: '' });
  const [need2fa, setNeed2fa] = useState(false);
  const [err, setErr] = useState('');
  const [busy, setBusy] = useState(false);
  const set = (k) => (e) => setF({ ...f, [k]: e.target.type === 'checkbox' ? e.target.checked : e.target.value });
  const reg = mode === 'register';
  const submit = async (e) => {
    e.preventDefault();
    setBusy(true); setErr('');
    try {
      const r = reg
        ? await api.post('/auth/register', { companyName: f.companyName, name: f.name, email: f.email, password: f.password })
        : await api.post('/auth/login', { username: f.username, password: f.password, ...(need2fa ? { code: f.code } : {}) });
      setToken(r.token);
      onLogin(r.user);
    } catch (x) { if (x.data?.need2fa) setNeed2fa(true); setErr(x.message); } finally { setBusy(false); }
  };
  return (
    <div id="login">
      <div className="side">
        <div className="bgimg" />
        <div>
          <img className="logo-plate login-logo" src="/logo.png" alt="Marksuite" />
          <h1>Ver → Compreender → Decidir → Executar.</h1>
          <p>Não é mais um software de gestão. É um sistema de comando empresarial com IA, onde CRM, projectos, pessoas, facturação e contabilidade são instrumentos do motor de decisão. Crie a conta da sua empresa e comece já.</p>
          <div className="caps">{[['SEE', 'Ver o negócio'], ['THINK', 'Interpretar'], ['DECIDE', 'Decidir'], ['ACT', 'Executar']].map(([a, b]) => <div key={a}><b>{a}</b><small>{b}</small></div>)}</div>
        </div>
        <small style={{ color: '#9FB3CE' }}>© 2026 MarkSuite · Ambiente de testes multi-empresa</small>
      </div>
      <div className="form">
        <form onSubmit={submit}>
          <img className="form-logo" src="/logo.png" alt="Marksuite" />
          <h2>{reg ? 'Criar a conta da sua empresa' : 'Iniciar sessão'}</h2>
          {reg && LAND.buy && <p className="hint" style={{ fontWeight: 600 }}>Crie a conta para continuar com a compra do módulo escolhido.</p>}
          <p className="hint">{reg ? (LAND.buy ? 'A sua empresa fica isolada das outras.' : 'A sua empresa fica isolada das outras. Depois de entrar, escolha os módulos no menu Módulos.') : 'Entre com o seu email (ou utilizador) e palavra-passe.'}</p>
          {reg && <>
            <div className="field"><label htmlFor="co">Nome da empresa</label><input id="co" value={f.companyName} onChange={set('companyName')} required minLength={2} maxLength={120} /></div>
            <div className="field"><label htmlFor="nm">O seu nome</label><input id="nm" value={f.name} onChange={set('name')} autoComplete="name" required minLength={2} maxLength={120} /></div>
            <div className="field"><label htmlFor="em">Email</label><input id="em" type="email" value={f.email} onChange={set('email')} autoComplete="email" required /></div>
          </>}
          {!reg && <div className="field"><label htmlFor="user">Email ou utilizador</label><input id="user" value={f.username} onChange={set('username')} autoComplete="username" required /></div>}
          <div className="field"><label htmlFor="pass">Palavra-passe{reg ? ' (mín. 10 caracteres, com letras e números)' : ''}</label><input id="pass" type="password" value={f.password} onChange={set('password')} autoComplete={reg ? 'new-password' : 'current-password'} required minLength={reg ? 10 : 1} /></div>
          {!reg && need2fa && <div className="field"><label htmlFor="code">Código de autenticação (ou código de recuperação)</label><input id="code" value={f.code} onChange={set('code')} autoComplete="one-time-code" inputMode="numeric" autoFocus required /></div>}
          <button className="btn full" disabled={busy}>{busy ? 'Aguarde…' : reg ? 'Criar conta e entrar' : 'Entrar'}</button>
          <div className="login-err" role="alert">{err}</div>
          <p style={{ textAlign: 'center', marginTop: 14, fontSize: 13 }}>
            {reg ? 'Já tem conta? ' : 'Ainda não tem conta? '}
            <button type="button" style={{ color: 'var(--blue, #2563EB)', fontWeight: 600, padding: 0 }} onClick={() => { setMode(reg ? 'login' : 'register'); setErr(''); }}>{reg ? 'Iniciar sessão' : 'Registar a minha empresa'}</button>
          </p>
        </form>
      </div>
    </div>
  );
}

function Shell({ user, onLogout }) {
  const [page, setPage] = useState(() => { try { return sessionStorage.getItem('ms_buy') ? 'mod' : 'cc'; } catch { return 'cc'; } });
  const [open, setOpen] = useState(false);
  const [now, setNow] = useState(new Date());
  const toast = useToast();
  useEffect(() => { const t = setInterval(() => setNow(new Date()), 30000); return () => clearInterval(t); }, []);
  const go = (p) => { setPage(p); setOpen(false); window.scrollTo(0, 0); };
  const allowed = user.tenant?.modules;
  const NAVX = NAV.filter(([id]) => !allowed || allowed.includes(id));
  const Page = (NAVX.find((n) => n[0] === page) || NAVX[0])[3];
  const h = now.getHours();
  const greet = h < 12 ? 'Bom dia' : h < 19 ? 'Boa tarde' : 'Boa noite';
  const weekday = now.toLocaleDateString('pt-PT', { weekday: 'long' });
  return (
    <div id="app" className="on">
      <aside className={`side-nav ${open ? 'open' : ''}`}>
        <div className="brand"><div className="logo-plate"><img src="/logo.png" alt="Marksuite" /></div></div>
        <nav className="nav">
          {NAVX.filter(([id]) => id !== 'mon' || user.role === 'DIRECTOR_GERAL').map(([id, l, ic]) => (
            <button key={id} className={page === id ? 'active' : ''} onClick={() => go(id)}><Icon n={ic} size={18} />{l}</button>
          ))}
        </nav>
        <div className="side-quote"><p>"Disciplina hoje.<br />Mais resultados amanhã."</p><small>{user.tenant?.name || 'MarkSuite'}</small></div>
        <div className="side-foot">{user.tenant?.name} · <strong>{user.name}</strong> · <button style={{ color: '#93B4F5', fontWeight: 600, padding: 0 }} onClick={onLogout}>Sair</button></div>
      </aside>
      <div className="main">
        <header className="topbar">
          <button className="iconbtn menu-btn" onClick={() => setOpen(!open)} aria-label="Menu"><Icon n="home" size={18} /></button>
          <div className="spacer" />
          <div className="pill"><div className="avatar">{initials(user.name)}</div><div><strong>{user.name}</strong><br /><small style={{ color: 'var(--muted)' }}>{ROLE_L[user.role]}</small></div></div>
        </header>
        <main className="content">
          <Page user={user} go={go} greet={greet} now={now} weekday={weekday} toast={toast} />
        </main>
      </div>
    </div>
  );
}

// Primeiro acesso com palavra-passe temporária (conta criada pelo agente de vendas): obriga a definir uma palavra-passe pessoal
function ForcePassword({ user, onDone, onLogout }) {
  const [f, setF] = useState({ current: '', password: '', again: '' });
  const [err, setErr] = useState('');
  const [busy, setBusy] = useState(false);
  const set = (k) => (e) => setF({ ...f, [k]: e.target.value });
  const submit = async (e) => {
    e.preventDefault();
    if (f.password !== f.again) return setErr('As palavras-passe novas não coincidem.');
    setBusy(true); setErr('');
    try { await api.post('/auth/password', { current: f.current, password: f.password }); onDone(await api.get('/auth/me')); }
    catch (x) { setErr(x.message); } finally { setBusy(false); }
  };
  return (
    <div id="login">
      <div className="form" style={{ margin: 'auto' }}>
        <form onSubmit={submit}>
          <img className="form-logo" src="/logo.png" alt="Marksuite" />
          <h2>Defina a sua palavra-passe</h2>
          <p className="hint">Olá, {user.name}. Por segurança, troque a palavra-passe temporária que recebeu por uma só sua (mín. 10 caracteres, com letras e números).</p>
          <div className="field"><label htmlFor="cur">Palavra-passe temporária</label><input id="cur" type="password" value={f.current} onChange={set('current')} autoComplete="current-password" required /></div>
          <div className="field"><label htmlFor="np">Nova palavra-passe</label><input id="np" type="password" value={f.password} onChange={set('password')} autoComplete="new-password" required minLength={10} /></div>
          <div className="field"><label htmlFor="np2">Repita a nova palavra-passe</label><input id="np2" type="password" value={f.again} onChange={set('again')} autoComplete="new-password" required minLength={10} /></div>
          <button className="btn full" disabled={busy}>{busy ? 'Aguarde…' : 'Guardar e entrar'}</button>
          <div className="login-err" role="alert">{err}</div>
          <p style={{ textAlign: 'center', marginTop: 14, fontSize: 13 }}><button type="button" style={{ color: 'var(--blue, #2563EB)', fontWeight: 600, padding: 0 }} onClick={onLogout}>Sair</button></p>
        </form>
      </div>
    </div>
  );
}

// Teste gratuito terminado: a conta fica guardada, mas o acesso só volta com um plano pago
function TrialEnded({ user, onLogout }) {
  return (
    <div id="login">
      <div className="form" style={{ margin: 'auto' }}>
        <div>
          <img className="form-logo" src="/logo.png" alt="Marksuite" />
          <h2>O seu teste terminou</h2>
          <p className="hint">Olá, {user.name}. O período de teste de {user.tenant?.name} terminou. Os seus dados estão guardados: para continuar a usar o MarkSuite, fale com a nossa equipe e adquira o sistema.</p>
          <p className="hint">Pode responder à nossa mensagem no WhatsApp com “Quero adquirir” e a equipe comercial entra em contacto consigo.</p>
          <button className="btn full" onClick={onLogout}>Sair</button>
        </div>
      </div>
    </div>
  );
}

function Root() {
  const [user, setUser] = useState(null);
  const [ready, setReady] = useState(!getToken());
  useEffect(() => {
    if (!getToken()) return;
    api.get('/auth/me').then(setUser).catch(() => setToken(null)).finally(() => setReady(true));
  }, []);
  // Reporta erros do navegador ao servidor (aparecem na página Monitorização)
  useEffect(() => {
    const send = (message, stack) => {
      if (!getToken()) return;
      api.post('/monitor/client-error', { message: String(message).slice(0, 500), stack: stack ? String(stack).slice(0, 8000) : undefined }).catch(() => {});
    };
    const onErr = (e) => send(e.message || 'Erro de JavaScript', e.error?.stack);
    const onRej = (e) => send(e.reason?.message || String(e.reason), e.reason?.stack);
    window.addEventListener('error', onErr);
    window.addEventListener('unhandledrejection', onRej);
    return () => { window.removeEventListener('error', onErr); window.removeEventListener('unhandledrejection', onRej); };
  }, []);
  useEffect(() => {
    const f = () => { setToken(null); setUser(null); };
    window.addEventListener('marksuite:logout', f);
    return () => window.removeEventListener('marksuite:logout', f);
  }, []);
  if (!ready) return <div className="loading">A carregar…</div>;
  if (!user) return <Login onLogin={setUser} />;
  const out = () => { setToken(null); setUser(null); };
  if (user.mustChangePassword) return <ForcePassword user={user} onDone={setUser} onLogout={out} />;
  if (user.tenant?.trialExpired) return <TrialEnded user={user} onLogout={out} />;
  return <Shell user={user} onLogout={() => { setToken(null); setUser(null); }} />;
}

export default function App() {
  return <ToastProvider><Root /></ToastProvider>;
}
