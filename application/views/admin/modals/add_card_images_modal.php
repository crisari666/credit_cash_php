<!-- Modal imagenes tipadas al crear tarjeta -->
<div class="modal fade" id="modalAddCardImages" tabindex="-1" role="dialog" aria-labelledby="modalAddCardImagesLabel">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="modalAddCardImagesLabel">Imagenes del cliente</h4>
      </div>
      <div class="modal-body">
        <p class="text-muted">Adjunta Documento, Casa y Trabajo. Toca la miniatura para verla en grande.</p>
        <?php
        $slots = array(
          'documento' => 'Documento',
          'casa' => 'Casa',
          'trabajo' => 'Trabajo',
        );
        foreach ($slots as $key => $label): ?>
        <div class="form-group" style="margin-bottom:16px;">
          <label class="control-label bold" for="foto_<? echo $key; ?>"><? echo $label; ?></label>
          <input type="file" id="foto_<? echo $key; ?>" class="form-control js-typed-foto" data-tipo="<? echo $key; ?>" accept="image/*">
          <div class="js-typed-thumb-wrap" data-tipo="<? echo $key; ?>" style="margin-top:8px; display:none;">
            <button type="button" class="btn btn-link js-open-foto-preview" data-tipo="<? echo $key; ?>" style="padding:0;" title="Ver vista previa" aria-label="Ver vista previa <? echo $label; ?>">
              <img class="js-typed-thumb" data-tipo="<? echo $key; ?>" src="" alt="Vista previa <? echo $label; ?>" style="max-width:120px;height:auto;border:1px solid #ddd;border-radius:4px;cursor:pointer;">
            </button>
          </div>
        </div>
        <?php endforeach ?>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary" data-dismiss="modal">Listo</button>
      </div>
    </div>
  </div>
</div>
