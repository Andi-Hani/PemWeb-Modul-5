<?php
// Mengubah nilai variabel agar kondisi terpenuhi
$umur = 18;
$sudah_punya_sim = true;

// Mengecek apakah boleh mengemudi
if ($umur >= 17 && $sudah_punya_sim == true) {
    echo "Anda boleh mengemudi.";
} else {
    echo "Anda tidak boleh mengemudi.";
}
?>