var overlay = document.getElementById('overlay')
var btn = document.getElementById('modal-btn')
var modal = document.getElementById('modal')
var modalTable = document.getElementById('modal-table')
var btnTheme = document.getElementById('btn-theme')
var btnCloseModal = document.getElementById('close-modal-btn')

if (overlay) {
    overlay.addEventListener('click', abrirModal)
}

function abrirModal() {
    if (!overlay || !modal) return
    var wantOpen = overlay.classList.contains('hidden')
    var o = overlay
    var m = modal

    if (wantOpen) {
        setBoxPositionToOpen(o)   
        setBoxPositionToOpen(m)
        document.documentElement.classList.add('overflow-hidden')
        document.body.classList.add('overflow-hidden')
    }
    
    if (! wantOpen) {
        alternarClass(o) 
        alternarClass(m) 
        document.documentElement.classList.remove('overflow-hidden')
        document.body.classList.remove('overflow-hidden')
    } 
}

function alternarClass(o) {
    if (o) o.classList.toggle('hidden') 
}

function setBoxPositionToOpen(o) {
    alternarClass(o)
    if (o) o.classList.add('abrir') 
}

// Persistência do tema
const temasalvo = localStorage.getItem('tema');
changeMode(temasalvo === 'escuro')

if (btnTheme) {
    btnTheme.addEventListener('click', () => {
        var corpo = document.getElementById('corpo')
        if (!corpo) return;
        const isescuro = corpo.classList.toggle('dark');

        changeMode(isescuro);
        localStorage.setItem('tema', isescuro ? 'escuro' : 'claro');
    }) // Dark Mode
}

function changeMode(tipo) {
    var corpo = document.getElementById('corpo')

    if (tipo == true) {
        if (corpo) corpo.classList.add('dark')
        if (btnTheme) btnTheme.innerHTML = '<i class="fa-solid fa-sun"></i>';
        return
    } 

    if (tipo == false) {
        if (corpo) corpo.classList.remove('dark')
        if (btnTheme) btnTheme.innerHTML = '<i class="fa-solid fa-moon"></i>';
        return
    }
}
