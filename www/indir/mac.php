<?php
// Mac disk görüntüsünün indirme bağlantısı (sitedeki düğme ve Gindeks'in güncellemesi); sayaç sayac.php'de
require __DIR__ . '/sayac.php';
indir('mac', 'surum-mac.json', 'dmg');
