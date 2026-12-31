'use strict';
const menu=document.querySelector('.menu'), nav=document.querySelector('#nav-links');
menu.addEventListener('click',()=>{const open=nav.classList.toggle('open');menu.setAttribute('aria-expanded',String(open));});
nav.querySelectorAll('a').forEach(a=>a.addEventListener('click',()=>{nav.classList.remove('open');menu.setAttribute('aria-expanded','false');}));
const cards = [...document.querySelectorAll('[data-category]')];
const empty = document.querySelector('#catalog-empty');
document.querySelectorAll('[data-filter]').forEach(el => el.addEventListener('click', () => {
    const category = el.dataset.filter;
    cards.forEach(card => { card.hidden = category !== 'all' && card.dataset.category !== category; });
    if (empty) empty.hidden = cards.some(card => !card.hidden);
}));
const product=document.querySelector('#produto');document.querySelectorAll('[data-product]').forEach(a=>a.addEventListener('click',()=>{product.value=a.dataset.product;}));
const form=document.querySelector('#order-form'), summary=document.querySelector('#summary'), result=document.querySelector('#result');
form.addEventListener('submit',e=>{e.preventDefault();const val=id=>document.getElementById(id).value.trim();summary.value=['Solicitação de orçamento — Ateliê Criativo','Nome: '+val('nome'),'WhatsApp: '+val('telefone'),'Produto: '+product.selectedOptions[0].textContent,'Quantidade: '+val('quantidade'),'Data desejada: '+(val('data')||'A combinar'),'Detalhes: '+(val('detalhes')||'A combinar')].join('\n');result.hidden=false;document.querySelector('#copy-status').textContent='';});
document.querySelector('#copy').addEventListener('click',async()=>{try{await navigator.clipboard.writeText(summary.value);document.querySelector('#copy-status').textContent='Resumo copiado.';}catch{summary.focus();summary.select();document.querySelector('#copy-status').textContent='Selecione e copie o resumo manualmente.';}});
