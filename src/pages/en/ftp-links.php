<?php
$doc = [
    'title' => 'How to open FTP links now that browsers dropped FTP',
    'lead' => 'You click a link that starts with <code>ftp://</code> and nothing happens, or the browser shows an error. Chrome, Edge and Firefox no longer open FTP links, but the files are usually still there. With {app} such links open in your browser again, with one click.',
    'article' => '2026-12-02',
    'sections' => [
        ['h' => 'Why FTP links stopped working',
         'p' => [
             'Chrome turned FTP off in version 88 (January 2021) and removed it completely in version 95. Edge, Opera and Brave are built on Chrome and did the same, and Firefox removed FTP in version 90 (July 2021). The reason: FTP is old, unencrypted and rarely used by browsers. But <code>ftp://</code> links are still everywhere: on university and government sites, in software documentation, in old forum posts and in e-mails.',
         ]],
        ['h' => 'Let {app} open FTP links (recommended)',
         'ol' => [
             'Open [[login|the {app} login page]] on your computer.',
             'Click <b>Open FTP links with {app}</b> below the login form.',
             'Your browser asks whether {app} may open FTP links: confirm with <b>Allow</b>. In some browsers this question only appears when you click your first FTP link.',
             'From now on, every <code>ftp://</code>, <code>ftps://</code> or <code>sftp://</code> link you click opens in {app}, with the server and folder already filled in. A link to a file opens its folder with the file selected.',
             'Click <b>Connect</b>. Public servers need no user name or password; for your own server, type your password.',
         ]],
        ['p' => [
             'This works in Chrome, Edge, Firefox and other browsers on computers. Most browsers on phones don’t let websites open links of other types; there, use the next way.',
         ]],
        ['h' => 'Open a single FTP link by hand',
         'p' => [
             'Copy the link, for example <code>ftp://ftp.example.org/pub/docs/manual.pdf</code>. On [[login|the login page]], choose <b>FTP</b>, enter the server (<code>ftp.example.org</code>) and, under <i>Advanced options</i>, the folder as <i>Start in directory</i> (<code>/pub/docs</code>). Leave the user name empty for a public server and click <b>Connect</b>.',
         ]],
        ['h' => 'Other ways',
         'ul' => [
             '<b>Windows File Explorer</b> still opens FTP servers: paste the address into its address bar.',
             '<b>A desktop FTP program</b> such as FileZilla, WinSCP or Cyberduck: paste the address or enter the server.',
             '<b>The command line</b>: <code>curl -O ftp://ftp.example.org/pub/docs/manual.pdf</code> downloads a file; <code>wget</code> works too.',
         ]],
        ['h' => 'Safety',
         'ul' => [
             'Some links contain a password (<code>ftp://user:password@server/</code>). {app} never uses it and never sends it anywhere: the link is read in your browser only, and you type the password yourself.',
             'Plain FTP is not encrypted. That is fine for public files, but for your own server use FTP over TLS or SFTP if it supports them: [[ftp-ftps-sftp|FTP, FTPS or SFTP?]]',
             'To stop {app} from opening FTP links: in Chrome and Edge, go to <i>Settings → Privacy and security → Site settings → Additional permissions → Protocol handlers</i>; in Firefox, to <i>Settings → General → Applications</i> and search for “ftp”.',
         ]],
    ],
    'cta' => 'Open {app}',
    'related' => ['online-ftp', 'ftp-ftps-sftp', 'faq'],
];
require N2F_ROOT . '/src/pages/_shared/guide.php';
