<aside class="w-full xl:w-2/5 2xl:w-2/5 mt-2 md:mt-0">
    <form id="contactForm" class="xl:pl-20 2xl:pl-32 space-y-4 animate-slideInRight" method="POST" action="/index">
        <input
            type="text"
            name="nome"
            placeholder="Digite o seu nome..."
            class="p-4 w-full bg-white/80 focus:outline-none placeholder:text-gray-900 focus:ring-2 focus:ring-orange-500 transition" />
        <input
            type="email"
            name="email"
            placeholder="Digite o seu e-mail..."
            class="p-4 w-full bg-white/80 focus:outline-none placeholder:text-gray-900 focus:ring-2 focus:ring-orange-500 transition" />
        <input
            type="tel"
            id="telefoneInput"
            name="telefone"
            placeholder="Digite o seu telefone..."
            class="p-4 w-full bg-white/80 focus:outline-none placeholder:text-gray-900 focus:ring-2 focus:ring-orange-500 transition" />
        <input
            type="number"
            name="idade"
            placeholder="Digite a sua idade..."
            min="1"
            max="121"
            class="p-4 w-full bg-white/80 focus:outline-none placeholder:text-gray-900 focus:ring-2 focus:ring-orange-500 transition" />
        <input
            type="text"
            name="captcha"
            placeholder="2 + 5 = ?"
            class="p-4 w-full bg-white/80 focus:outline-none placeholder:text-gray-900 focus:ring-2 focus:ring-orange-500 transition" />
        <button
            type="submit"
            class="bg-orange-500 text-sm md:text-lg font-bold text-white p-4 w-full hover:bg-orange-600 active:scale-[0.98] transition-all duration-200 shadow-lg hover:shadow-xl uppercase cursor-pointer">Quero atingir os meus objetivos</button>
    </form>

    <script>
        // Função para aplicar máscara no telefone
        function maskPhone(value) {
            const numbers = value.replace(/\D/g, '');
            
            if (numbers.length === 0) return '';
            if (numbers.length <= 2) return `(${numbers}`;
            if (numbers.length <= 6) return `(${numbers.slice(0, 2)}) ${numbers.slice(2)}`;
            
            if (numbers.length <= 10) {
                return `(${numbers.slice(0, 2)}) ${numbers.slice(2, 6)}-${numbers.slice(6)}`;
            } else {
                return `(${numbers.slice(0, 2)}) ${numbers.slice(2, 7)}-${numbers.slice(7, 11)}`;
            }
        }
        
        // Função para remover máscara - Telefone
        function unmaskPhone(value) {
            return value.replace(/\D/g, '');
        }
        
        // Aplicar máscara enquanto digita - Telefone
        const telefoneInput = document.getElementById('telefoneInput');
        telefoneInput.addEventListener('input', (e) => {
            e.target.value = maskPhone(e.target.value);
        });
        
        document.getElementById('contactForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const formData = new FormData(e.target);
            
            // Remover máscara do telefone antes de enviar
            const telefoneWithMask = formData.get('telefone');
            formData.set('telefone', unmaskPhone(telefoneWithMask));
            
            try {
                const response = await fetch(e.target.action, {
                    method: 'POST',
                    body: formData
                });
                
                
                const data = await response.json();
                
                if (data.success) {
                    showToast('Informações enviadas com sucesso!', 'success');
                    e.target.reset();
                } else if (data.validacoes) {
                    const errorList = data.validacoes.map(erro => '• ' + erro).join('\n');
                    showToast('Erro:\n' + errorList, 'error');
                }
            } catch (error) {
                console.error('Fetch error:', error);
                showToast('Erro ao enviar formulário: ' + error.message, 'error');
            }
        });
        
        function showToast(message, type) {
            const existingToast = document.getElementById('dynamicToast');
            if (existingToast) existingToast.remove();
            
            const toast = document.createElement('div');
            toast.id = 'dynamicToast';
            toast.className = `toast ${type}`;
            toast.innerHTML = message.replace(/\n/g, '<br>');
            document.body.appendChild(toast);
            
            setTimeout(() => {
                toast.classList.add('fade-out');
                setTimeout(() => toast.remove(), 500);
            }, 10000);
        }
    </script>
</aside>
