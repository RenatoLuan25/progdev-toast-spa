<?php ?>
<!doctype html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>PROG.DEV • Protótipo acadêmico</title>
  <style>
    
    * { box-sizing: border-box; }
    body { font-family: Arial, sans-serif; margin: 0; background: #f7f7f7; color: #333; }
    .navbar { background: #2367c7; color: #fff; padding: 8px 0; }
    .navbar .wrap { max-width: 860px; margin: 0 auto; display: flex; align-items: center; padding: 0 10px; }
    .brand { font-weight: bold; font-size: 18px; }
    nav { margin-left: auto; }
    nav a { color: #fff; text-decoration: none; font-size: 14px; padding: 6px 8px; margin-left: 6px; border-radius: 2px; }
    nav a:hover { text-decoration: underline; }
    nav a.active { background: rgba(255,255,255,0.25); }
    .container { max-width: 860px; margin: 0 auto; padding: 12px; }
    .hero { background: #fff; border: 1px solid #dcdcdc; border-radius: 3px; padding: 12px; }
    .hero h1 { margin: 0 0 8px; }
    footer { background: #2367c7; color: #fff; text-align: center; font-size: 13px; padding: 12px 8px; margin-top: 18px; }
    footer a { color: #fff; text-decoration: underline; }
    /* Toast simples */
    #toast-container { position: fixed; top: 16px; left: 50%; transform: translateX(-50%); display: flex; flex-direction: column; gap: 8px; z-index: 9999; }
    .toast { min-width: 260px; max-width: 420px; background: #fff; border: 1px solid #dcdcdc; border-left: 6px solid #d9534f; border-radius: 4px; padding: 10px 12px; box-shadow: 0 2px 8px rgba(0,0,0,.12); font-family: Arial, sans-serif; font-size: 14px; color: #333; display: flex; align-items: flex-start; gap: 10px; }
    .toast .icon { background: #d9534f; color: #fff; width: 22px; height: 22px; border-radius: 50%; display: grid; place-items: center; font-weight: bold; }
    .toast .content { flex: 1; line-height: 1.3; }
    .toast .title { font-weight: bold; margin: 0 0 2px; }
    .toast .msg { margin: 0; }
    .toast .close { background: transparent; border: none; font-size: 16px; cursor: pointer; color: #666; line-height: 1; padding: 2px 4px; }
    .toast .close:hover { color: #000; }
    .toast.show { opacity: 1; }
    .toast.hide { opacity: 0; transition: opacity .2s linear; }
  </style>
</head>
<body>
  <header class="navbar">
    <div class="wrap">
      <div class="brand">PROG.DEV</div>
      <nav>
        <a href="#/home" data-route="home" class="active">Home</a>
        <a href="#/quem" data-route="quem">Quem Somos</a>
      </nav>
    </div>
  </header>

  <main id="app" class="container"></main>

  <footer>
    <span>© <?php echo date('Y'); ?> PROG.DEV</span>
  </footer>

 
  <div id="toast-container"></div>

  <script>
  
    const routes = {
      home: () => `
        <section class="hero">
          <h1>Bem-vindo à PROG.DEV</h1>
          <p>Protótipo acadêmico simples com exemplo de feedback visual (toast) para erros.</p>
          <button onclick="simularErro()">Simular Erro</button>
        </section>
      `,
      quem: () => `
        <section class="hero">
          <h1>Quem Somos</h1>
          <p>A <strong>PROG.DEV</strong> é uma empresa fictícia criada para fins de estudo.</p>
        </section>
      `
    };

    const app = document.getElementById("app");
    function setActive(route){
      document.querySelectorAll('nav a[data-route]').forEach(a=>{
        a.classList.toggle('active', a.dataset.route===route);
      });
    }
    function renderFromHash(){
      const route = (location.hash.replace("#/","") || "home");
      app.innerHTML = (routes[route] ? routes[route]() : routes.home());
      setActive(route);
    }
    window.addEventListener("hashchange", renderFromHash);
    document.addEventListener("DOMContentLoaded", renderFromHash);

 
    function showToast({ title = "Aviso", message = "", duration = 4000 }) {
      const wrap = document.getElementById("toast-container");
      const el = document.createElement("div");
      el.className = "toast show";
      el.innerHTML = `
        <div class="icon">!</div>
        <div class="content">
          <p class="title">${title}</p>
          <p class="msg">${message}</p>
        </div>
        <button class="close" aria-label="Fechar">&times;</button>
      `;
      el.querySelector(".close").onclick = () => removeToast(el);
      wrap.appendChild(el);
      const timer = setTimeout(() => removeToast(el), duration);
      function removeToast(node) {
        clearTimeout(timer);
        node.classList.add("hide");
        setTimeout(() => node.remove(), 200);
      }
    }
    function toastError(msg) { showToast({ title: "Erro", message: msg, duration: 5000 }); }

    // Simulação de erro
    function simularErro() {
      toastError("Erro ao buscar itens recentes: Request failed with status code 404");
    }
  </script>
</body>
</html>
