const SECTION_PATH={"Vie municipale":"vie-municipale","Santé":"sante","Environnement":"environnement","Enseignement":"enseignement","Services":"services","Urbanisme":"urbanisme","Démarches":"demarches"};
const pageUrl=(section,slug)=>`/pages/${section?SECTION_PATH[section]+"/":""}${slug}.php`;
const NAV=[
 ["Actualités",null,pageUrl(null,"actualites")],
 ["Vie municipale",[["Accès au village","acces-au-village"],["Conseil municipal",[["Maire","maire"],["Adjoints","adjoints-au-maire"],["Conseillers municipaux","conseillers-municipaux"],["Délibérations 2026","2026-1"],["Comptes rendus 2026","2026"]]],["Services communaux",[["Accueil en mairie","accueil-en-mairie"],["Salle de rencontre","salle-de-rencontre-"],["Cimetière","cimetiere"],["Entretien de la commune","entretien-commune"]]],["Plan du village","plan-du-village"],["Histoire","histoire"],["Communauté de communes","communaute-de-communes-"]]],
 ["Santé",[["Défibrillateur","defibrillateur"],["Don du sang","don-du-sang"],["Hôpitaux","hopitaux"],["Médecine générale","medecine-generale"],["Pharmacie","pharmacie"],["Dentiste","dentiste"],["Kinésithérapie","kinesitherapie"],["Infirmier(e)s","infirmier-e-s"],["Psychologue","psychologue"],["Ambulances","ambulances"]]],
 ["Environnement",[["Tri sélectif","collecte-tri-selectif"],["Ordures ménagères","ordures-menageres"],["Déchèterie","decheterie"],["Bruits","bruits"],["Syndicat Bassin Vouge","syndicat-bassin-vouge"]]],
 ["Enseignement",[["Maternelle","maternelle"],["Élémentaire","elementaire"],["Collège","college"],["Lycée","lycee"]]],
 ["Services",[["Petite enfance","petite-enfance"],["Microcrèche","microcreche"],["Restauration scolaire","restauration-scolaire"],["Accueil périscolaire","accueil-periscolaire"],["Accueil de loisirs","accueil-de-loisirs"],["Agence postale","agence-postale"],["Finances publiques","centre-des-finances-publiques"],["Covoiturage","covoiturage"],["Bus","bus"],["Taxi","taxi"],["Comité des fêtes","presentation"],["Office du tourisme","office-du-tourisme"]]],
 ["Commerces",null,pageUrl(null,"commerces")],
 ["Urbanisme",[["Urbanisme","urbanisme"],["Chronologie du P.L.U.","chronologie-de-la-procedure"]]],
 ["Démarches",[["Carte d’identité","carte-nationale-d-identite"],["Préfecture","prefecture"]]],
 ["Urgences",null,pageUrl(null,"urgences")]
];
const L=(t,s,g)=>`<a href="${pageUrl(g,s)}">${t}</a>`;
const flattenMenuItems=items=>items.flatMap(([label,target])=>Array.isArray(target)?flattenMenuItems(target):[[label,target]]);
const menu=document.getElementById("menu"),drawer=document.getElementById("drawer"),themes=document.getElementById("themes");
const themeToggle=document.getElementById("theme-toggle");
if(themeToggle){
  const root=document.documentElement;
  const systemTheme=window.matchMedia("(prefers-color-scheme: dark)");
  const currentTheme=()=>root.dataset.theme||(systemTheme.matches?"dark":"light");
  const updateThemeToggle=()=>{
    const isDark=currentTheme()==="dark";
    themeToggle.setAttribute("aria-pressed",String(isDark));
  };
  updateThemeToggle();
  themeToggle.addEventListener("click",()=>{
    const nextTheme=currentTheme()==="dark"?"light":"dark";
    root.dataset.theme=nextTheme;
    updateThemeToggle();
    try{
      localStorage.setItem("saulon-theme",nextTheme);
    }catch(error){
      console.error("Impossible d’enregistrer la préférence de thème.",error);
    }
  });
  systemTheme.addEventListener("change",()=>{if(!root.dataset.theme)updateThemeToggle()});
}
const INDEX=[];
NAV.forEach(([t,sub,url])=>{
  if(!sub){
    INDEX.push([t,t,url]);
    menu.insertAdjacentHTML("beforeend",`<li><a href="${url}">${t}</a></li>`);
    drawer.insertAdjacentHTML("beforeend",`<a class="direct" href="${url}">${t}</a>`);return;
  }
  flattenMenuItems(sub).forEach(([a,s])=>INDEX.push([a,t,pageUrl(t,s)]));
  const menuItems=sub.map(([a,s])=>Array.isArray(s)
    ?`<details class="sub-group"><summary>${a}</summary><div>${s.map(([child,slug])=>L(child,slug,t)).join("")}</div></details>`
    :L(a,s,t)).join("");
  menu.insertAdjacentHTML("beforeend",`<li><button aria-haspopup="true">${t}</button><div class="sub"><div>${menuItems}</div></div></li>`);
  const items=sub.map(([a,s])=>Array.isArray(s)
    ?`<li><details class="drawer-group"><summary>${a}</summary><ul>${s.map(([child,slug])=>`<li>${L(child,slug,t)}</li>`).join("")}</ul></details></li>`
    :`<li>${L(a,s,t)}</li>`).join("");
  drawer.insertAdjacentHTML("beforeend",`<details><summary>${t}</summary><ul>${items}</ul></details>`);
  if(themes&&["Vie municipale","Santé","Environnement","Services"].includes(t))
    themes.insertAdjacentHTML("beforeend",`<div class="theme"><h3>${t}</h3><ul>${flattenMenuItems(sub).map(([a,s])=>`<li>${L(a,s,t)}</li>`).join("")}</ul></div>`);
});
document.querySelectorAll(".sub-group").forEach(group=>{
  const closeGroup=()=>{
    if(!group.matches(":hover")&&!group.contains(document.activeElement))group.open=false;
  };
  group.addEventListener("mouseenter",()=>{group.open=true});
  group.addEventListener("mouseleave",closeGroup);
  group.addEventListener("focusin",()=>{group.open=true});
  group.addEventListener("focusout",closeGroup);
});
const burger=document.getElementById("burger");
burger.onclick=()=>{const o=drawer.classList.toggle("open");burger.setAttribute("aria-expanded",o);burger.textContent=o?"Fermer":"Menu"};

// Recherche dans les pages du site
const norm=s=>s.normalize("NFD").replace(/[\u0300-\u036f]/g,"").toLowerCase();
const q=document.getElementById("q"),res=document.getElementById("results");
if(q&&res){
  q.addEventListener("input",()=>{
    const v=norm(q.value.trim());
    if(!v){res.classList.remove("on");res.innerHTML="";return}
    const hits=INDEX.filter(([a,g])=>norm(a+" "+g).includes(v)).slice(0,8);
    res.innerHTML=hits.length?hits.map(([a,g,u])=>`<a href="${u}"><span>${a}</span><small>${g}</small></a>`).join(""):"<p>Aucune page trouvée. Essayez un autre mot.</p>";
    res.classList.add("on");
  });
  document.addEventListener("click",e=>{if(!e.target.closest(".search"))res.classList.remove("on")});
  document.addEventListener("keydown",e=>{if(e.key==="/"&&document.activeElement!==q){e.preventDefault();q.focus()}if(e.key==="Escape")res.classList.remove("on")});
}
