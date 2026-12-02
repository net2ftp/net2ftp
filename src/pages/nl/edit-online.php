<?php
$doc = [
    'title' => 'Bestanden online op uw server bewerken',
    'lead' => 'Een tikfout op uw website verbeteren, een instelling in een configuratiebestand wijzigen of een PHP-script bijwerken: rechtstreeks op uw FTP- of SFTP-server, vanuit elke browser. Zonder downloaden, bewerken en weer uploaden.',
    'sections' => [
        ['h' => 'Een echte code-editor',
         'ul' => [
             'Syntaxkleuring voor PHP, HTML, CSS, JavaScript en meer dan 20 andere talen, met regelnummers.',
             'Zoeken en vervangen in het bestand (<kbd>Ctrl</kbd>+<kbd>F</kbd>), opslaan met <kbd>Ctrl</kbd>+<kbd>S</kbd>.',
             'De tekencodering en regeleinden van het bestand blijven behouden: Windows- en Unix-bestanden blijven zoals ze waren.',
             '<b>Geen verloren wijzigingen</b>: heeft iemand anders het bestand op de server gewijzigd nadat u het opende, dan waarschuwt {app} u voordat het overschreven wordt.',
         ],
         'shot' => ['edit', 'De code-editor met syntaxkleuring.']],
        ['h' => 'Vinden wat er moet veranderen',
         'p' => [
             '<b>Zoeken</b> vindt tekst in alle bestanden van een map en de submappen, bijvoorbeeld een oud e-mailadres of een database-instelling. U kunt het zoeken beperken tot bepaalde bestanden (<code>*.php *.html</code>) of een reguliere expressie gebruiken. Klik op een resultaat om het bestand op die regel te openen.',
         ]],
        ['h' => 'Rond de editor',
         'ul' => [
             'Nieuwe bestanden en mappen maken, bestanden hernoemen en kopiëren om een reservekopie te houden voordat u ze wijzigt.',
             'Rechten wijzigen, bijvoorbeeld <code>644</code> voor bestanden en <code>755</code> voor mappen.',
             'Een bladwijzer maken: elk bestand in de editor heeft een eigen adres, zodat u er direct naar terug kunt.',
         ]],
    ],
    'cta' => 'Editor openen',
    'related' => ['online-ftp', 'move-website', 'faq'],
];
require N2F_ROOT . '/src/pages/_shared/guide.php';
