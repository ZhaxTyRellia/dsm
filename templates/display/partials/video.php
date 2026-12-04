<?php
$liveQuery = !empty($isPreview) ? '?autoplay=1&preview=1' : '?autoplay=1&unmuted=1';
?>
<div class="video-responsive">
    <iframe id="live-player"
        src="<?= $e($liveSrc) ?><?= $liveQuery ?>"
        allow="autoplay; encrypted-media; fullscreen; picture-in-picture">
    </iframe>
</div>

<script>
    var liveSource = <?= json_encode((string) $liveSrc, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
    var liveQuery = <?= json_encode($liveQuery) ?>;

    function nextVideo() {
        var player = document.getElementById("live-player");
        if (player) player.src = liveSource + liveQuery;
    }
</script>