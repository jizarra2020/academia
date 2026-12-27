                <div class="flex gap-6 border-b border-dark-border mb-6">
                    <button
                        wire:click="switchTab('overview')"
                        class="pb-3 text-sm font-medium border-b-2 transition-colors {{ $activeTab === 'overview' ? 'border-gold-400 text-gold-400' : 'border-transparent text-slate-400 hover:text-white' }}"
                    >
                        Resumen
                    </button>
                    <button
                        wire:click="switchTab('resources')"
                        class="pb-3 text-sm font-medium border-b-2 transition-colors {{ $activeTab === 'resources' ? 'border-gold-400 text-gold-400' : 'border-transparent text-slate-400 hover:text-white' }}"
                    >
                        Recursos
                    </button>
                    <button
                        wire:click="switchTab('notes')"
                        class="pb-3 text-sm font-medium border-b-2 transition-colors {{ $activeTab === 'notes' ? 'border-gold-400 text-gold-400' : 'border-transparent text-slate-400 hover:text-white' }}"
                    >
                        Notas
                    </button>
                    <button
                        wire:click="switchTab('announcements')"
                        class="pb-3 text-sm font-medium border-b-2 transition-colors {{ $activeTab === 'announcements' ? 'border-gold-400 text-gold-400' : 'border-transparent text-slate-400 hover:text-white' }}"
                    >
                        Anuncios
                    </button>
                </div>
