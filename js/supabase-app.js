// Configuração Supabase - Império Variedades
const SUPABASE_URL = "https://wcrocpktzdcoxrpyqprb.supabase.co";
const SUPABASE_ANON_KEY = "sb_publishable_J5H68mbirdx7CHpzTUOw0Q_kyESd4EL";
const db = supabase.createClient(SUPABASE_URL, SUPABASE_ANON_KEY);

const PIX_CHAVE = "29cffa04-ed7e-46f6-b79f-1b252e4d557c";
const PIX_NOME = "IMPERIO VARIEDADES";
const PIX_CIDADE = "SAO PAULO";
const WHATSAPP_LOJA = "5511912286515";

function formatarMoeda(valor) {
  return Number(valor || 0).toLocaleString("pt-BR", { style: "currency", currency: "BRL" });
}

function resolverImagem(imagem) {
  if (!imagem) return "img/uploads/logo_imperio.png";
  if (/^https?:\/\//i.test(imagem)) return imagem;
  const limpo = String(imagem).replace(/^(?:\.\/|\/)?(?:img\/)?uploads\//i, "").trim();
  return limpo ? `img/uploads/${encodeURIComponent(limpo)}` : "img/uploads/logo_imperio.png";
}

// --- SESSÃO CLIENTE & ADMIN (localStorage) ---
function getClienteLogado() {
  try { return JSON.parse(localStorage.getItem("imperio_cliente") || "null"); }
  catch { return null; }
}
function setClienteLogado(cliente) {
  if (cliente) localStorage.setItem("imperio_cliente", JSON.stringify(cliente));
  else localStorage.removeItem("imperio_cliente");
}

function getAdminLogado() {
  try { return JSON.parse(localStorage.getItem("imperio_admin") || "null"); }
  catch { return null; }
}
function setAdminLogado(admin) {
  if (admin) localStorage.setItem("imperio_admin", JSON.stringify(admin));
  else localStorage.removeItem("imperio_admin");
}

function sairSistema() {
  setClienteLogado(null);
  setAdminLogado(null);
  window.location.href = "index.html";
}

// --- CARRINHO (localStorage) ---
function getCarrinho() {
  try { return JSON.parse(localStorage.getItem("imperio_carrinho") || "[]"); }
  catch { return []; }
}
function salvarCarrinho(carrinho) {
  localStorage.setItem("imperio_carrinho", JSON.stringify(carrinho));
  atualizarBadgeCarrinho();
}
function atualizarBadgeCarrinho() {
  const total = getCarrinho().reduce((acc, i) => acc + Number(i.quantidade || 0), 0);
  document.querySelectorAll(".cart-badge-count").forEach(el => el.textContent = total);
}

// --- PIX ESTÁTICO EMV + CRC16 ---
function gerarPayloadPixEstatico(pixChave = PIX_CHAVE, merchantName = PIX_NOME, merchantCity = PIX_CIDADE) {
  const gui = "0014br.gov.bcb.pix";
  const subKey = "01" + String(pixChave.length).padStart(2, "0") + pixChave;
  const tag26Val = gui + subKey;
  const tag26 = "26" + String(tag26Val.length).padStart(2, "0") + tag26Val;

  let payload = "000201" + tag26 + "5204000053039865802BR";
  payload += "59" + String(merchantName.length).padStart(2, "0") + merchantName;
  payload += "60" + String(merchantCity.length).padStart(2, "0") + merchantCity;
  payload += "62070503***6304";

  let crc = 0xFFFF;
  for (let i = 0; i < payload.length; i++) {
    crc ^= (payload.charCodeAt(i) << 8);
    for (let j = 0; j < 8; j++) {
      crc = (crc & 0x8000) ? (((crc << 1) ^ 0x1021) & 0xFFFF) : ((crc << 1) & 0xFFFF);
    }
  }
  return payload + crc.toString(16).toUpperCase().padStart(4, "0");
}

// --- HEADER & FOOTER COMPARTILHADOS ---
function renderHeaderFooter() {
  const headerEl = document.getElementById("app-header");
  if (headerEl) {
    const admin = getAdminLogado();
    const cliente = getClienteLogado();
    let acoesHtml = "";
    if (admin) {
      acoesHtml = `
        <span class="text-warning small fw-bold d-none d-md-inline">👑 ${admin.nome || "Staff"}</span>
        <a href="admin.html" class="btn btn-warning btn-sm fw-bold">Painel Admin</a>
        <button type="button" onclick="sairSistema()" class="btn btn-danger btn-sm">Sair</button>
      `;
    } else if (cliente) {
      const primeiroNome = (cliente.nome_completo || "Cliente").trim().split(" ")[0];
      acoesHtml = `
        <div class="dropdown">
          <button class="btn btn-dark border-warning text-warning dropdown-toggle btn-sm" type="button" data-bs-toggle="dropdown">
            Olá, ${primeiroNome}!
          </button>
          <ul class="dropdown-menu dropdown-menu-dark bg-black border-warning">
            <li><a class="dropdown-item text-white" href="editar_perfil.html">Dados Pessoais</a></li>
            <li><a class="dropdown-item text-white" href="meus_pedidos.html">Meus Pedidos</a></li>
            <li><hr class="dropdown-divider border-secondary"></li>
            <li><button type="button" class="dropdown-item text-danger" onclick="sairSistema()">Sair</button></li>
          </ul>
        </div>
      `;
    } else {
      acoesHtml = `
        <a href="cadastro.html" class="btn btn-warning btn-sm fw-bold px-3">Cadastro</a>
        <a href="login.html" class="btn btn-outline-warning btn-sm fw-bold px-3">Entrar</a>
      `;
    }

    headerEl.innerHTML = `
      <header class="topo-site d-flex align-items-center justify-content-between px-3 px-md-4 py-2" style="background: #111; border-bottom: 1px solid #d4af37;">
        <div class="logo-container">
          <a href="index.html">
            <img src="img/uploads/logo_imperio.png" alt="Império Variedades" style="max-height: 60px;">
          </a>
        </div>
        <div class="busca mx-2 mx-md-3" style="max-width: 400px; width: 100%;">
          <form onsubmit="buscarNaLoja(event)" class="input-group">
            <input type="text" id="input-busca-topo" class="form-control form-control-sm bg-dark text-white border-secondary" placeholder="Buscar produtos...">
            <button type="submit" class="btn btn-warning btn-sm">🔍</button>
          </form>
        </div>
        <div class="acoes d-flex align-items-center gap-2 gap-md-3">
          ${acoesHtml}
          <a href="carrinho.html" class="btn btn-dark border-warning text-warning btn-sm position-relative">
            🛒 <span class="cart-badge-count position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">0</span>
          </a>
        </div>
      </header>
    `;
  }

  const footerEl = document.getElementById("app-footer");
  if (footerEl) {
    footerEl.innerHTML = `
      <footer class="footer-site bg-black text-white pt-5 pb-3 border-top border-warning mt-5">
        <div class="container text-center">
          <p class="text-secondary mb-4" style="font-size: 0.95rem;">
            Produtos selecionados com qualidade, segurança e entrega rápida para todo Brasil.
          </p>
          <div class="row justify-content-center text-md-start mb-4">
            <div class="col-md-3 col-6 mb-3">
              <h5 class="text-warning fw-bold mb-3" style="font-size: 1.1rem;">Institucional</h5>
              <ul class="list-unstyled">
                <li><a href="institucional.html?secao=quem_somos" class="text-decoration-none text-white-50">Quem Somos</a></li>

<li><a href="institucional.html?secao=privacidade" class="text-decoration-none text-white-50">Política de Privacidade</a></li>
                <li><a href="institucional.html?secao=termos" class="text-decoration-none text-white-50">Termos de Uso</a></li>
            <li><a href="https://wa.me/5511912286515" target="_blank">(WatsApp)1191228-6515</a></li>
              </ul>
            </div>
            <div class="col-md-3 col-6 mb-3">
              <h5 class="text-warning fw-bold mb-3" style="font-size: 1.1rem;">Atendimento</h5>
              <ul class="list-unstyled">
                <li><a href="institucional.html?secao=como_comprar" class="text-decoration-none text-white-50">Como Comprar</a></li>
                <li><a href="institucional.html?secao=entregas" class="text-decoration-none text-white-50">Entregas</a></li>
                <li><a href="institucional.html?secao=trocas" class="text-decoration-none text-white-50">Trocas e Devoluções</a></li>
              </ul>
            </div>
          </div>
          <div class="border-top border-secondary pt-3 mt-3 text-secondary" style="font-size: 0.85rem;">
            © 2026 Império Variedades. Todos os direitos reservados.
          </div>
        </div>
      </footer>
    `;
  }
  atualizarBadgeCarrinho();
}

function buscarNaLoja(e) {
  e.preventDefault();
  const q = document.getElementById("input-busca-topo").value.trim();
  window.location.href = q ? `index.html?q=${encodeURIComponent(q)}` : "index.html";
}

document.addEventListener("DOMContentLoaded", renderHeaderFooter);
