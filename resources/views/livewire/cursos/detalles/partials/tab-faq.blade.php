                    <section x-show="activeTab === 'faq'" x-transition class="scroll-mt-32">
                        <h3 class="text-2xl font-bold text-white mb-6">Preguntas Frecuentes</h3>
                        <div class="space-y-4">
                            @if($course->faqs && is_array($course->faqs) && count($course->faqs) > 0)
                                @foreach($course->faqs as $faq)
                                    <details class="group bg-dark-card rounded-xl border border-gray-800 overflow-hidden transition-all duration-300 open:ring-1 open:ring-gold-400/50">
                                        <summary class="flex items-center justify-between p-5 cursor-pointer bg-gray-800/50 hover:bg-gray-800 transition select-none">
                                            <h4 class="font-semibold text-white">{{ $faq['question'] ?? '' }}</h4>
                                            <i class="fas fa-chevron-down text-gray-400 transition-transform group-open:rotate-180"></i>
                                        </summary>
                                        <div class="p-5 border-t border-gray-700 bg-gray-900/50 text-gray-300 text-sm leading-relaxed">
                                            {{ $faq['answer'] ?? '' }}
                                        </div>
                                    </details>
                                @endforeach
                            @else
                                <p class="text-gray-500 text-center py-8">No hay preguntas frecuentes disponibles.</p>
                            @endif
                        </div>
                    </section>
