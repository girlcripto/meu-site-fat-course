function toggleMenu() {
    const nav = document.getElementById("main-nav");
    nav.style.display = nav.style.display === "block" ? "none" : "block";
}

// Adiciona validações e outras interações após o carregamento do conteúdo da página.
document.addEventListener('DOMContentLoaded', () => {

    // --- VALIDAÇÃO DE DATA MÍNIMA PARA FORMULÁRIOS ---
    const dataInput = document.getElementById('data-evento');
    
    if (dataInput) {
        const hoje = new Date();
        
        // Ajusta para o fuso horário local (ex: America/Sao_Paulo)
        const hojeString = hoje.toLocaleDateString('pt-BR', {timeZone: 'America/Sao_Paulo'});
        const [dia, mes, ano] = hojeString.split('/');

        // Formata para YYYY-MM-DD, que é o formato que o input[type=date] espera
        const dataMinima = `${ano}-${mes.padStart(2, '0')}-${dia.padStart(2, '0')}`;
        
        dataInput.setAttribute('min', dataMinima);
    }
});
