{{-- Modal pratinjau gambar. Pemicu: elemen [data-lightbox] dengan data-src, data-title, data-caption --}}
<div class="tr-lightbox" id="trLightbox" role="dialog" aria-modal="true" aria-label="Pratinjau foto" hidden>
    <button type="button" class="tr-lb-btn tr-lb-close" data-lb="close" aria-label="Tutup"><x-icon name="x" /></button>
    <button type="button" class="tr-lb-btn tr-lb-prev" data-lb="prev" aria-label="Foto sebelumnya"><x-icon name="chevron-left" /></button>
    <button type="button" class="tr-lb-btn tr-lb-next" data-lb="next" aria-label="Foto berikutnya"><x-icon name="chevron-right" /></button>
    <figure>
        <img src="" alt="" id="trLightboxImg">
        <figcaption><strong id="trLightboxTitle"></strong><span id="trLightboxCaption"></span></figcaption>
    </figure>
</div>
