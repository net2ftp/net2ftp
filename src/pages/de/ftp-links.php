<?php
$doc = [
    'title' => 'FTP-Links öffnen, seit Browser kein FTP mehr können',
    'lead' => 'Sie klicken auf einen Link, der mit <code>ftp://</code> beginnt, und nichts passiert oder der Browser zeigt einen Fehler. Chrome, Edge und Firefox öffnen keine FTP-Links mehr, doch die Dateien sind meist noch da. Mit {app} öffnen sich solche Links wieder im Browser, mit einem Klick.',
    'article' => '2026-12-02',
    'sections' => [
        ['h' => 'Warum FTP-Links nicht mehr funktionieren',
         'p' => [
             'Chrome hat FTP in Version 88 (Januar 2021) abgeschaltet und in Version 95 ganz entfernt. Edge, Opera und Brave basieren auf Chrome und haben dasselbe getan; Firefox hat FTP in Version 90 (Juli 2021) entfernt. Der Grund: FTP ist alt, unverschlüsselt und wurde in Browsern kaum noch genutzt. Doch <code>ftp://</code>-Links gibt es weiterhin überall: auf Websites von Hochschulen und Behörden, in Software-Dokumentationen, in alten Forenbeiträgen und in E-Mails.',
         ]],
        ['h' => 'FTP-Links mit {app} öffnen (empfohlen)',
         'ol' => [
             'Öffnen Sie [[login|die Anmeldeseite von {app}]] auf Ihrem Computer.',
             'Klicken Sie unter dem Anmeldeformular auf <b>FTP-Links mit {app} öffnen</b>.',
             'Der Browser fragt, ob {app} FTP-Links öffnen darf: Bestätigen Sie mit <b>Zulassen</b>. Manche Browser stellen diese Frage erst, wenn Sie auf Ihren ersten FTP-Link klicken.',
             'Ab jetzt öffnet sich jeder <code>ftp://</code>-, <code>ftps://</code>- oder <code>sftp://</code>-Link, den Sie anklicken, in {app}, mit bereits ausgefülltem Server und Ordner. Ein Link auf eine Datei öffnet ihren Ordner, mit der Datei ausgewählt.',
             'Klicken Sie auf <b>Verbinden</b>. Öffentliche Server brauchen weder Benutzernamen noch Passwort; für Ihren eigenen Server geben Sie Ihr Passwort ein.',
         ]],
        ['p' => [
             'Das funktioniert in Chrome, Edge, Firefox und anderen Browsern auf Computern. Die meisten Browser auf Smartphones erlauben Websites nicht, Links anderer Art zu öffnen; dort hilft der nächste Weg.',
         ]],
        ['h' => 'Einen einzelnen FTP-Link von Hand öffnen',
         'p' => [
             'Kopieren Sie den Link, zum Beispiel <code>ftp://ftp.example.org/pub/docs/manual.pdf</code>. Wählen Sie auf [[login|der Anmeldeseite]] <b>FTP</b>, tragen Sie den Server ein (<code>ftp.example.org</code>) und unter <i>Erweiterte Optionen</i> den Ordner als <i>Startverzeichnis</i> (<code>/pub/docs</code>). Lassen Sie den Benutzernamen bei einem öffentlichen Server leer und klicken Sie auf <b>Verbinden</b>.',
         ]],
        ['h' => 'Weitere Wege',
         'ul' => [
             'Der <b>Windows-Explorer</b> öffnet FTP-Server weiterhin: Fügen Sie die Adresse in seine Adresszeile ein.',
             'Ein <b>FTP-Programm</b> wie FileZilla, WinSCP oder Cyberduck: Adresse einfügen oder Server eintragen.',
             'Die <b>Kommandozeile</b>: <code>curl -O ftp://ftp.example.org/pub/docs/manual.pdf</code> lädt eine Datei herunter; <code>wget</code> geht auch.',
         ]],
        ['h' => 'Sicherheit',
         'ul' => [
             'Manche Links enthalten ein Passwort (<code>ftp://benutzer:passwort@server/</code>). {app} verwendet es nie und sendet es nirgendwohin: Der Link wird nur in Ihrem Browser gelesen, und das Passwort geben Sie selbst ein.',
             'Einfaches FTP ist nicht verschlüsselt. Für öffentliche Dateien ist das in Ordnung; für Ihren eigenen Server verwenden Sie FTP über TLS oder SFTP, wenn er es unterstützt: [[ftp-ftps-sftp|FTP, FTPS oder SFTP?]]',
             'Damit {app} keine FTP-Links mehr öffnet: in Chrome und Edge unter <i>Einstellungen → Datenschutz und Sicherheit → Website-Einstellungen → Zusätzliche Berechtigungen → Protokoll-Handler</i>; in Firefox unter <i>Einstellungen → Allgemein → Anwendungen</i>, Suche nach „ftp“.',
         ]],
    ],
    'cta' => '{app} öffnen',
    'related' => ['online-ftp', 'ftp-ftps-sftp', 'faq'],
];
require N2F_ROOT . '/src/pages/_shared/guide.php';
