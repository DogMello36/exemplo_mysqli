<div class="modal fade" id="excluirModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="excluirLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius:14px; border:1px solid #e2e8f0; overflow:hidden;">

            <div class="modal-header" style="background:#0f172a; border-bottom:none; padding:1.25rem 1.5rem;">
                <div style="display:flex; align-items:center; gap:10px;">
                    <div style="width:36px;height:36px;border-radius:9px;background:#fef2f2;display:flex;align-items:center;justify-content:center;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="#dc2626" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                    </div>
                    <h5 class="modal-title" id="excluirLabel" style="color:#fff; font-weight:700; font-size:1rem; margin:0;">
                        Excluir moto
                    </h5>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fechar"></button>
            </div>

            <div class="modal-body" style="padding:1.5rem; background:#ffffff;">
                <p style="color:#0f172a; font-size:.95rem; font-weight:600; margin-bottom:4px;">Tem certeza que deseja excluir?</p>
                <p style="color:#64748b; font-size:.85rem; margin:0;">Esta ação não pode ser desfeita. O registro será removido permanentemente do catálogo.</p>
            </div>

            <div class="modal-footer" style="background:#f8fafc; border-top:1px solid #e2e8f0; padding:.9rem 1.5rem; gap:8px;">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal"
                        style="border:1px solid #e2e8f0; border-radius:8px; font-size:.85rem; font-weight:600; color:#64748b;">
                    Cancelar
                </button>
                <a id="confirmar" href="#"
                   style="background:#dc2626; color:#fff; border:none; border-radius:8px; padding:8px 20px; font-size:.85rem; font-weight:700; text-decoration:none; display:inline-flex; align-items:center; gap:6px; transition:opacity .15s;"
                   onmouseover="this.style.opacity='.85'" onmouseout="this.style.opacity='1'">
                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                    Sim, excluir
                </a>
            </div>

        </div>
    </div>
</div>
