<?php
// Windows kurucusunun indirme bağlantısı (sitedeki düğme ve Gindeks'in güncellemesi); sayaç sayac.php'de
require __DIR__ . '/sayac.php';
indir('windows', 'surum.json', 'exe');
