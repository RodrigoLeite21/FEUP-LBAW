document.addEventListener('DOMContentLoaded', () => {
    const input = document.getElementById('user_search');
    const resultsBox = document.getElementById('user_search_results');

    input.addEventListener('input', async () => {
        let query = input.value.trim();

        if (query.length < 1) {
            resultsBox.classList.add('hidden');
            resultsBox.innerHTML = '';
            return;
        }

        const response = await fetch(`/search-users?query=${encodeURIComponent(query)}`);
        const users = await response.json();

        console.log(users);

        if (users.length === 0) {
            resultsBox.innerHTML = `
                <div class="p-2 text-gray-500">Sem resultados</div>
            `;
        } else {
            resultsBox.innerHTML = users.map(user => `
                <div class="flex items-center gap-3 p-2 hover:bg-gray-100 cursor-pointer user-result-item"
                     data-id="${user.id}"
                     data-name="${user.name}"
                     data-username="${user.username}">
                     
                    ${user.profile_url
                        ? `<img src="${user.profile_url}" class="w-8 h-8 rounded-full object-cover">`
                        : `<div class="w-8 h-8 bg-gray-300 rounded-full"></div>`
                    }

                    <div class="flex flex-col">
                        <span class="font-medium">${user.name}</span>
                        <span class="text-sm text-gray-600">@${user.username}</span>
                    </div>
                </div>
            `).join('');
        }

        resultsBox.classList.remove('hidden');
    });

    // Fechar cortina ao clicar fora
    document.addEventListener('click', (e) => {
        if (!resultsBox.contains(e.target) && e.target !== input) {
            resultsBox.classList.add('hidden');
        }
    });
});
