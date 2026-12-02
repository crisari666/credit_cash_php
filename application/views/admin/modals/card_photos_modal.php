<!-- Modal fotos tipadas del cliente -->
<div class="modal fade" id="modalCardPhotos" tabindex="-1" role="dialog" aria-labelledby="modalCardPhotosLabel">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="modalCardPhotosLabel">Fotos del cliente</h4>
      </div>
      <div class="modal-body">
        <div id="cardPhotosGallery">
          <?php
          $labels = array('documento' => 'Documento', 'casa' => 'Casa', 'trabajo' => 'Trabajo');
          foreach ($labels as $tipo => $label): ?>
          <div class="form-group js-manage-foto-slot" data-tipo="<? echo $tipo; ?>" style="margin-bottom:16px;">
            <label class="control-label bold"><? echo $label; ?></label>
            <div class="js-manage-foto-empty text-muted" data-tipo="<? echo $tipo; ?>">Sin imagen de <? echo strtolower($label); ?>.</div>
            <div class="js-manage-foto-thumb-wrap" data-tipo="<? echo $tipo; ?>" style="display:none; margin-bottom:8px;">
              <button type="button" class="btn btn-link js-manage-open-preview" data-tipo="<? echo $tipo; ?>" style="padding:0;" title="Ver vista previa" aria-label="Ver vista previa <? echo $label; ?>">
                <img class="js-manage-foto-thumb" data-tipo="<? echo $tipo; ?>" src="" alt="<? echo $label; ?>" style="max-width:160px;height:auto;border:1px solid #ddd;border-radius:4px;cursor:pointer;">
              </button>
            </div>
            <input type="file" class="form-control js-manage-foto-input" data-tipo="<? echo $tipo; ?>" accept="image/*">
          </div>
          <?php endforeach ?>
        </div>
        <div id="manageFotosAlert" class="alert" style="display:none;" role="alert"></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
        <button type="button" id="btnUploadCardFotos" class="btn btn-primary">
          Guardar fotos <i class="fa fa-upload" aria-hidden="true"></i>
        </button>
      </div>
    </div>
  </div>
</div>
