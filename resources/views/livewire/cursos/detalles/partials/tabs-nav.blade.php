                <div class="sticky top-0 z-30 bg-dark-bg/95 backdrop-blur border-b border-gray-700 pt-2">
                    <nav class="flex space-x-8 overflow-x-auto hide-scroll" aria-label="Tabs">
                        <button @click="activeTab = 'overview'" :class="{ 'active text-gold-400 border-gold-400': activeTab === 'overview', 'text-gray-400 hover:text-gray-200 border-transparent': activeTab !== 'overview' }" class="nav-link whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm transition-colors">
                            Resumen
                        </button>
                        <button @click="activeTab = 'curriculum'" :class="{ 'active text-gold-400 border-gold-400': activeTab === 'curriculum', 'text-gray-400 hover:text-gray-200 border-transparent': activeTab !== 'curriculum' }" class="nav-link whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm transition-colors">
                            Contenido
                        </button>
                        <button @click="activeTab = 'faq'" :class="{ 'active text-gold-400 border-gold-400': activeTab === 'faq', 'text-gray-400 hover:text-gray-200 border-transparent': activeTab !== 'faq' }" class="nav-link whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm transition-colors">
                            Preguntas Frecuentes
                        </button>
                        <button @click="activeTab = 'announcements'" :class="{ 'active text-gold-400 border-gold-400': activeTab === 'announcements', 'text-gray-400 hover:text-gray-200 border-transparent': activeTab !== 'announcements' }" class="nav-link whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm transition-colors">
                            Anuncios
                        </button>
                        <button @click="activeTab = 'reviews'" :class="{ 'active text-gold-400 border-gold-400': activeTab === 'reviews', 'text-gray-400 hover:text-gray-200 border-transparent': activeTab !== 'reviews' }" class="nav-link whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm transition-colors">
                            Reseñas
                        </button>
                    </nav>
                </div>
