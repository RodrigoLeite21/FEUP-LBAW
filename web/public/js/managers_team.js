document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[id^="manage-team-modal-"]').forEach(modal => {

        const searchInput = modal.querySelector('#user_search, #manager_search');
        const resultsDiv = modal.querySelector('#user_search_results, #manager_search_results');
        const listContainer = modal.querySelector('#managers_list');
        const hiddenContainer = modal.querySelector('#managersHiddenInputs');

        if (!searchInput || !listContainer || !hiddenContainer) return;

        const generateUid = () => 'm_' + Math.random().toString(36).slice(2, 9);

        let selectedManagers = Array.from(listContainer.querySelectorAll('.manager-item')).map(el => ({
            id: el.dataset.userId || null,
            name: el.dataset.userName || el.querySelector('.manager-name')?.textContent?.trim() || '',
            username: el.dataset.userUsername ?? el.querySelector('.manager-username')?.textContent?.replace(/^@/, '')?.trim() ?? null,
            profileUrl: el.dataset.profileUrl || null,
            existing: !!el.dataset.userId,
            removed: false,
            uid: el.dataset.uid ?? generateUid()
        }));

        function renderList() {
            listContainer.innerHTML = '';

            selectedManagers.forEach(m => {
                const el = document.createElement('div');
                el.className = 'manager-item flex flex-col items-center p-2 border border-gray-200 rounded w-26';

                let avatar;
                if (m.profileUrl) {
                    avatar = document.createElement('img');
                    avatar.src = m.profileUrl;
                    avatar.className = 'w-10 h-10 rounded-full object-cover mb-2';
                }
                else {
                    avatar = document.createElement('div');
                    avatar.className = 'w-10 h-10 rounded-full bg-gray-300 flex items-center justify-center mb-2 border-2 border-white shadow-sm';
                    avatar.innerHTML = `
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            class="w-4 h-4 text-gray-600">
                            <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2" />
                            <circle cx="12" cy="7" r="4" />
                        </svg>
                    `;
                }

                const nameSpan = document.createElement('span');
                nameSpan.className = 'text-sm text-center truncate w-full';
                nameSpan.textContent = m.name;

                const usernameSpan = document.createElement('span');
                usernameSpan.className = 'text-xs text-center text-gray-500 truncate w-full';
                usernameSpan.textContent = m.username ? '@' + m.username : '';

                const removeBtn = document.createElement('button');
                removeBtn.className = "text-red-500 text-xs mt-2 hover:underline";
                removeBtn.type = "button";
                removeBtn.textContent = m.existing ? 'Remove' : 'Remove';

                removeBtn.addEventListener('click', () => {
                    const idx = selectedManagers.findIndex(x => x.uid === m.uid);
                    if (idx === -1) return;

                    selectedManagers.splice(idx, 1);
                    renderList();
                    updateHiddenInputs();
                });

                el.appendChild(avatar);
                el.appendChild(nameSpan);
                el.appendChild(usernameSpan);
                el.appendChild(removeBtn);
                listContainer.appendChild(el);
            });

            updateHiddenInputs();
        }

        function updateHiddenInputs() {
            hiddenContainer.innerHTML = '';

            selectedManagers.forEach(m => {
                if (m.id) {
                    hiddenContainer.insertAdjacentHTML(
                        'beforeend',
                        `<input type="hidden" name="listed_managers_ids[]" value="${m.id}">`
                    );
                }
            });
        }

        searchInput.addEventListener('input', async () => {
            const query = searchInput.value.trim();

            if (query.length < 2) {
                resultsDiv.classList.add('hidden');
                resultsDiv.innerHTML = '';
                return;
            }

            const excludeIds = selectedManagers
                .map(m => m.id ? String(m.id) : null)
                .filter(Boolean);

            const excludeParam = encodeURIComponent(JSON.stringify(excludeIds));

            let data = [];
            await sendAjaxRequest(
                'GET',
                `/search-users?query=${encodeURIComponent(query)}&exclude=${excludeParam}`,
                null,
                (json) => {
                    data = json;
                }
            );

            if (!Array.isArray(data) || data.length === 0) {
                resultsDiv.innerHTML = `<div class="p-2 text-gray-500">No users found</div>`;
            }
            else {
                resultsDiv.innerHTML = data.map(u => `
                    <div class="flex items-center gap-3 p-2 hover:bg-gray-100 cursor-pointer"
                         data-id="${u.id}"
                         data-name="${u.name}"
                         data-username="${u.username ?? ''}"
                         data-profile-url="${u.profile_url ?? ''}">
                         
                         ${u.profile_url 
                             ? `<img src="${u.profile_url}" class="w-8 h-8 rounded-full object-cover" alt="${u.name}">`
                             : `<div class="w-8 h-8 rounded-full bg-gray-300 flex items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                        class="w-4 h-4 text-gray-600">
                                        <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2" />
                                        <circle cx="12" cy="7" r="4" />
                                    </svg>
                                </div>`}

                        <div class="flex flex-col">
                            <span class="font-medium">${u.name}</span>
                            <span class="text-xs text-gray-500">@${u.username}</span>
                        </div>
                    </div>
                `).join('');
            }

            resultsDiv.classList.remove('hidden');

            resultsDiv.querySelectorAll('[data-id]').forEach(item => {
                item.addEventListener('click', () => {
                    const id = item.dataset.id;

                    if (selectedManagers.some(m => String(m.id) === String(id))) {
                        searchInput.value = '';
                        resultsDiv.classList.add('hidden');
                        return;
                    }

                    selectedManagers.push({
                        id,
                        name: item.dataset.name,
                        username: item.dataset.username,
                        profileUrl: item.dataset.profileUrl || null,
                        existing: false,
                        removed: false,
                        uid: generateUid()
                    });

                    searchInput.value = '';
                    resultsDiv.classList.add('hidden');
                    resultsDiv.innerHTML = '';
                    renderList();
                });
            });
        });

        document.addEventListener('click', e => {
            if (!resultsDiv.contains(e.target) && e.target !== searchInput) {
                resultsDiv.classList.add('hidden');
            }
        });

        renderList();
    });
});
