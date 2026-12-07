document.addEventListener("DOMContentLoaded", function () {
  // Neon boot screen, followed by a welcome popup on each homepage visit.
  const loading = document.getElementById("hudLoading");
  const greeting = document.getElementById("hudGreeting");
  const progress = document.getElementById("loaderProgress");
  const percent = document.getElementById("loaderPercent");
  const welcomeOverlay = document.getElementById("welcomeOverlay");
  let previousFocus;
  const closeWelcome = () => {
    if (welcomeOverlay) { welcomeOverlay.classList.add("hud-exit"); setTimeout(() => { welcomeOverlay.hidden = true; welcomeOverlay.classList.remove("hud-exit"); }, matchMedia("(prefers-reduced-motion: reduce)").matches ? 0 : 350); }
    if (previousFocus && previousFocus.isConnected) previousFocus.focus();
  };
  const showWelcome = (force = false) => {
    if (!welcomeOverlay || (!force && !document.body.classList.contains("page-home"))) return;
    previousFocus = document.activeElement;
    welcomeOverlay.hidden = false;
    welcomeOverlay.classList.remove("hud-boot", "hud-exit");
    loading.hidden = true; greeting.hidden = false;
    document.getElementById("welcomeEnter")?.focus();
  };
  document.getElementById("welcomeEnter")?.addEventListener("click", closeWelcome);
  document.getElementById("welcomeClose")?.addEventListener("click", closeWelcome);
  welcomeOverlay?.addEventListener("click", e => { if (e.target === welcomeOverlay && !welcomeOverlay.classList.contains("hud-boot")) closeWelcome(); });
  document.addEventListener("keydown", e => {
    if (!welcomeOverlay || welcomeOverlay.hidden || welcomeOverlay.classList.contains("hud-boot")) return;
    if (e.key === "Escape") closeWelcome();
    if (e.key === "Tab") {
      const buttons = [...welcomeOverlay.querySelectorAll("button")];
      if (e.shiftKey && document.activeElement === buttons[0]) { e.preventDefault(); buttons.at(-1).focus(); }
      else if (!e.shiftKey && document.activeElement === buttons.at(-1)) { e.preventDefault(); buttons[0].focus(); }
    }
  });
  document.querySelectorAll("[data-welcome-replay]").forEach(b => b.addEventListener("click", () => showWelcome(true)));
  // One persistent HUD: loading and greeting share the same rings and panel.
  if (welcomeOverlay && document.body.classList.contains("page-home")) {
    previousFocus = document.activeElement;
    welcomeOverlay.classList.add("hud-boot");
    welcomeOverlay.hidden = false;
    loading.hidden = false; greeting.hidden = true;
    let reduced = matchMedia("(prefers-reduced-motion: reduce)").matches;
    try { reduced ||= localStorage.getItem("car-motion") === "reduce"; } catch (_) {}
    const duration = reduced ? 250 : 2200;
    const start = performance.now();
    const timer = setInterval(() => {
      const value = Math.min(100, Math.floor((performance.now()-start)/duration*100));
      progress.style.width = value + "%"; percent.textContent = value + "%";
      document.getElementById("hudSys").textContent = value + "%";
      if (value === 100) {
        clearInterval(timer);
        setTimeout(() => showWelcome(true), reduced ? 0 : 180);
      }
    }, 40);
  }

  const menuToggle = document.getElementById("menuToggle");
  const navLinks = document.getElementById("navLinks");
  if (menuToggle && navLinks) {
    menuToggle.addEventListener("click", function () {
      const open = navLinks.classList.toggle("active");
      menuToggle.setAttribute("aria-expanded", String(open));
      menuToggle.setAttribute("aria-label", open ? "Close navigation" : "Open navigation");
      menuToggle.classList.toggle("open", open);
    });
    navLinks.querySelectorAll("a").forEach(link => link.addEventListener("click", () => {
      navLinks.classList.remove("active"); menuToggle.classList.remove("open"); menuToggle.setAttribute("aria-expanded", "false");
    }));
    window.addEventListener("resize", () => { if (false) { navLinks.classList.remove("active"); menuToggle.classList.remove("open"); menuToggle.setAttribute("aria-expanded", "false"); } });
  }
  document.querySelectorAll(".delete-form").forEach(form => form.addEventListener("submit", event => { if (!confirm("Are you sure you want to delete this pending request?")) event.preventDefault(); }));

  // Theme and font preferences
  const root = document.documentElement;
  const applyTheme = theme => { root.dataset.theme = theme; localStorage.setItem("car-theme", theme); document.querySelectorAll("[data-theme-choice]").forEach(b => b.classList.toggle("selected", b.dataset.themeChoice === theme)); };
  const applyFont = font => { root.dataset.font = font; localStorage.setItem("car-font", font); document.querySelectorAll("[data-font-choice]").forEach(b => b.classList.toggle("selected", b.dataset.fontChoice === font)); };
  applyTheme(localStorage.getItem("car-theme") || "dark"); applyFont(localStorage.getItem("car-font") || "sans");
  document.querySelectorAll("[data-theme-choice]").forEach(b => b.addEventListener("click", () => applyTheme(b.dataset.themeChoice)));
  document.querySelectorAll("[data-font-choice]").forEach(b => b.addEventListener("click", () => applyFont(b.dataset.fontChoice)));
  const motionToggle = document.getElementById("motionToggle");
  root.classList.toggle("reduce-motion", localStorage.getItem("car-motion") === "reduce");
  if (motionToggle) { motionToggle.checked = localStorage.getItem("car-motion") === "reduce"; root.classList.toggle("reduce-motion", motionToggle.checked); motionToggle.addEventListener("change", () => { localStorage.setItem("car-motion", motionToggle.checked ? "reduce" : "full"); root.classList.toggle("reduce-motion", motionToggle.checked); }); }

  // Live clock and welcome greeting
  const updateClock = () => { const now = new Date(); const time = now.toLocaleTimeString([], {hour:"2-digit", minute:"2-digit", second:"2-digit"}); const date = now.toLocaleDateString([], {weekday:"long", year:"numeric", month:"long", day:"numeric"}); ["footerClock", "settingsClock", "headerClock"].forEach(id => { const el = document.getElementById(id); if (el) el.textContent = time; }); const dateEl = document.getElementById("settingsDate"); if (dateEl) dateEl.textContent = date; };
  updateClock(); setInterval(updateClock, 1000);
  const welcome = document.getElementById("welcomeMessage"); if (welcome) { const h = new Date().getHours(); welcome.textContent = h < 12 ? "Good morning" : h < 18 ? "Good afternoon" : "Good evening"; }

  // Back-to-top control
  const topButton = document.getElementById("backToTop");
  if (topButton) { const show = () => topButton.classList.toggle("visible", window.scrollY > 350); window.addEventListener("scroll", show, {passive:true}); show(); topButton.addEventListener("click", () => window.scrollTo({top:0, behavior:"smooth"})); }

  // Site search: searches navigation destinations and visible page cards/headings.
  const search = document.getElementById("siteSearch"), results = document.getElementById("searchResults");
  if (search && results) {
    const pages = [{name:"Home", url:"index.php", terms:"home welcome overview"},{name:"About",url:"about.php",terms:"about company story mission"},{name:"Services",url:"services.php",terms:"services computer repair hardware software virus network maintenance"},{name:"Contact",url:"contact.php",terms:"contact message support"},{name:"Dashboard",url:"dashboard.php",terms:"dashboard request history account"},{name:"SYSTEM X",url:"systemx.php",terms:"tools tracking booking estimator terminal"},{name:"Settings",url:"settings.php",terms:"settings theme dark light serif font"}];
    search.addEventListener("input", () => { const q = search.value.trim().toLowerCase(); results.innerHTML = ""; if (!q) { results.classList.remove("show"); return; } const matches = pages.filter(p => (p.name+" "+p.terms).toLowerCase().includes(q)); if (!matches.length) { results.innerHTML = '<p class="search-empty">No matching pages found.</p>'; } else { matches.forEach(p => { const a=document.createElement("a"); a.href=p.url; a.textContent=p.name+" →"; results.appendChild(a); }); } results.classList.add("show"); });
    document.addEventListener("click", e => { if (!e.target.closest(".header-tools") && !e.target.closest(".search-results")) results.classList.remove("show"); });
    search.addEventListener("keydown", e => { if (e.key === "Escape") { search.value=""; results.classList.remove("show"); } if (e.key === "Enter") { const first=results.querySelector("a"); if(first) location.href=first.href; } });
    document.addEventListener("keydown", e => { if (e.key === "/" && !["INPUT","TEXTAREA"].includes(document.activeElement.tagName)) { e.preventDefault(); search.focus(); } });
  }

  // Send a copy of each new service request to Formspree, then let PHP save it to MySQL.
  const requestForm = document.getElementById("serviceRequestForm");
  if (requestForm) requestForm.addEventListener("submit", async function (event) {
    if (requestForm.dataset.emailSent === "yes") return;
    event.preventDefault();
    const status = document.getElementById("formspreeStatus");
    const submit = requestForm.querySelector('button[type="submit"]');
    const service = requestForm.querySelector('[name="service"]').value;
    const description = requestForm.querySelector('[name="description"]').value.trim();
    if (!service || !description) { requestForm.reportValidity(); return; }
    status.textContent = "Sending your email notification..."; status.className = "form-status is-pending"; submit.disabled = true;
    const data = new FormData();
    for (const key of ["Customer name", "Customer email", "_subject"]) { const field = requestForm.elements.namedItem(key); if (field) data.append(key, field.value); }
    data.append("Service", service); data.append("Description", description);
    for (const key of ["device", "payment_method", "estimate"]) data.append(key, requestForm.elements.namedItem(key).value);
    try {
      const response = await fetch(requestForm.dataset.formspree, { method:"POST", body:data, headers:{Accept:"application/json"} });
      if (!response.ok) throw new Error("Formspree could not accept the request. Check that the form is verified and try again.");
      requestForm.dataset.emailSent = "yes";
      status.textContent = "Email notification sent. Saving your request..."; status.className = "form-status is-success";
      requestForm.submit();
    } catch (error) { status.textContent = "Email notification failed. Saving your request anyway."; requestForm.submit(); }
  });
});

document.addEventListener("DOMContentLoaded",()=>{
const by=id=>document.getElementById(id);
if(by("scanStart")) by("scanStart").onclick=()=>{const b=by("scanStart");b.disabled=true;document.querySelector(".od-radar")?.classList.add("running");let n=0;by("scanProgress").value=0;const t=setInterval(()=>{n+=10;by("scanProgress").value=n;by("scanStatus").textContent=n===100?"Demo complete — no real device was scanned.":n<40?"Simulating memory check…":n<70?"Simulating storage check…":"Simulating system review…";if(n===100){clearInterval(t);b.disabled=false;document.querySelector(".od-radar")?.classList.remove("running");}},180);};
if(by("techIssue")) by("techIssue").onchange=e=>by("techAdvice").textContent=({slow:"Suggested service: Computer Maintenance.",wifi:"Suggested service: Network Support.",virus:"Suggested service: Virus Removal."})[e.target.value]||"Choose a symptom.";
document.querySelectorAll("[data-part]").forEach(b=>b.onclick=()=>by("partInfo").textContent=({CPU:"CPU executes instructions.",RAM:"RAM temporarily holds active data.",SSD:"SSD stores files and applications.",GPU:"GPU processes graphics."})[b.dataset.part]);
if(by("demoTerminal")) by("demoTerminal").onsubmit=e=>{e.preventDefault();by("terminalOutput").textContent=({help:"Commands: help, services, about, clear",services:"Computer repair, upgrades, software, security and networking.",about:"Ctrl+Alt+Repairs — Hit reset on your tech troubles.",clear:""})[by("command").value.trim().toLowerCase()]??"Unknown command. Try help.";};
});
