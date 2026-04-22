<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>API Contatti — Documentazione</title>
    <style>
        body { font-family: system-ui, sans-serif; max-width: 860px; margin: 40px auto; padding: 0 20px; color: #222; line-height: 1.6; }
        h1 { border-bottom: 2px solid #4a90d9; padding-bottom: 8px; color: #1a1a2e; }
        h2 { border-bottom: 1px solid #ddd; padding-bottom: 4px; color: #16213e; margin-top: 36px; }
        h3 { color: #0f3460; margin-top: 28px; }
        h4 { color: #444; }
        code { background: #f0f4f8; padding: 2px 6px; border-radius: 4px; font-size: .9em; }
        pre { background: #1e1e2e; color: #cdd6f4; padding: 16px; border-radius: 8px; overflow-x: auto; }
        pre code { background: none; padding: 0; color: inherit; font-size: .88em; }
        table { border-collapse: collapse; width: 100%; margin: 12px 0; }
        th { background: #4a90d9; color: #000; padding: 8px 12px; text-align: left; }
        td { padding: 7px 12px; border-bottom: 1px solid #e0e0e0; }
        tr:nth-child(even) td { background: #f7f9fc; }
        hr { border: none; border-top: 1px solid #ddd; margin: 24px 0; }
        p { margin: 6px 0; }
        .badge { display: inline-block; padding: 2px 8px; border-radius: 4px; font-size: .8em; font-weight: bold; color: #fff; margin-right: 6px; }
        .get    { background: #4a90d9; }
        .post   { background: #27ae60; }
        .put    { background: #e67e22; }
        .delete { background: #e74c3c; }
    </style>
</head>
<body>

<h1>API Contatti — Documentazione</h1>

<p><strong>File:</strong> <code>index.php</code><br>
<strong>Database:</strong> <code>my_bosco</code> · tabella <code>contatti</code><br>
<strong>Base URL:</strong> <code>http://bosco.altervista.org</code></p>

<hr>

<h2>Parametro globale: <code>mode</code></h2>

<p>Ogni endpoint accetta il parametro opzionale <code>mode</code> per scegliere il formato della risposta.</p>

<table>
    <thead><tr><th><code>mode</code></th><th>Formato risposta</th></tr></thead>
    <tbody>
        <tr><td><code>1</code></td><td>JSON <em>(default)</em></td></tr>
        <tr><td><code>0</code></td><td>XML</td></tr>
    </tbody>
</table>

<hr>

<h2>Endpoints</h2>

<!-- ===================== LIST ===================== -->
<h3>1. Lista completa</h3>
<p>Restituisce tutti i contatti ordinati per cognome e nome.</p>
<p><span class="badge get">GET</span> <code>?action=list</code></p>

<h4>Parametri query string</h4>
<table>
    <thead><tr><th>Parametro</th><th>Tipo</th><th>Obbligatorio</th><th>Descrizione</th></tr></thead>
    <tbody>
        <tr><td><code>action</code></td><td>string</td><td>sì</td><td>Valore: <code>list</code></td></tr>
        <tr><td><code>mode</code></td><td>int</td><td>no</td><td><code>0</code>=XML, <code>1</code>=JSON</td></tr>
    </tbody>
</table>

<h4>Esempi</h4>
<pre><code class="lang-bash"># JSON (default)
curl "http://bosco.altervista.org?action=list"

# XML
curl "http://bosco.altervista.org?action=list&amp;mode=0"</code></pre>

<h4>Risposta 200 JSON</h4>
<pre><code class="lang-json">{
  "data": [
    { "id": 1, "nome": "Mario", "cognome": "Rossi", "telefono": "333-1234567", "email": "mario@example.com" }
  ],
  "count": 1
}</code></pre>

<h4>Risposta 200 XML</h4>
<pre><code class="lang-xml">&lt;response&gt;
  &lt;data&gt;
    &lt;item&gt;
      &lt;id&gt;1&lt;/id&gt;
      &lt;nome&gt;Mario&lt;/nome&gt;
      &lt;cognome&gt;Rossi&lt;/cognome&gt;
      &lt;telefono&gt;333-1234567&lt;/telefono&gt;
      &lt;email&gt;mario@example.com&lt;/email&gt;
    &lt;/item&gt;
  &lt;/data&gt;
  &lt;count&gt;1&lt;/count&gt;
&lt;/response&gt;</code></pre>

<hr>

<!-- ===================== GET ===================== -->
<h3>2. Singolo contatto</h3>
<p>Restituisce un contatto tramite il suo <code>id</code>.</p>
<p><span class="badge get">GET</span> <code>?action=get&amp;id={id}</code></p>

<h4>Parametri query string</h4>
<table>
    <thead><tr><th>Parametro</th><th>Tipo</th><th>Obbligatorio</th><th>Descrizione</th></tr></thead>
    <tbody>
        <tr><td><code>action</code></td><td>string</td><td>sì</td><td>Valore: <code>get</code></td></tr>
        <tr><td><code>id</code></td><td>int</td><td>sì</td><td>ID del contatto</td></tr>
        <tr><td><code>mode</code></td><td>int</td><td>no</td><td><code>0</code>=XML, <code>1</code>=JSON</td></tr>
    </tbody>
</table>

<h4>Esempio</h4>
<pre><code class="lang-bash">curl "http://bosco.altervista.org?action=get&amp;id=1"</code></pre>

<h4>Risposta 200 JSON</h4>
<pre><code class="lang-json">{
  "id": 1,
  "nome": "Mario",
  "cognome": "Rossi",
  "telefono": "333-1234567",
  "email": "mario@example.com"
}</code></pre>

<h4>Errori</h4>
<table>
    <thead><tr><th>Codice</th><th>Messaggio</th></tr></thead>
    <tbody>
        <tr><td><code>400</code></td><td>Parametro id mancante</td></tr>
        <tr><td><code>404</code></td><td>Contatto non trovato</td></tr>
    </tbody>
</table>

<hr>

<!-- ===================== SEARCH ===================== -->
<h3>3. Ricerca</h3>
<p>Cerca contatti per nome o cognome (ricerca parziale, case-insensitive).</p>
<p><span class="badge get">GET</span> <code>?action=search&amp;q={testo}</code></p>

<h4>Parametri query string</h4>
<table>
    <thead><tr><th>Parametro</th><th>Tipo</th><th>Obbligatorio</th><th>Descrizione</th></tr></thead>
    <tbody>
        <tr><td><code>action</code></td><td>string</td><td>sì</td><td>Valore: <code>search</code></td></tr>
        <tr><td><code>q</code></td><td>string</td><td>sì</td><td>Testo da cercare</td></tr>
        <tr><td><code>mode</code></td><td>int</td><td>no</td><td><code>0</code>=XML, <code>1</code>=JSON</td></tr>
    </tbody>
</table>

<h4>Esempio</h4>
<pre><code class="lang-bash">curl "http://bosco.altervista.org?action=search&amp;q=mario"</code></pre>

<h4>Risposta 200 JSON</h4>
<pre><code class="lang-json">{
  "data": [
    { "id": 1, "nome": "Mario", "cognome": "Rossi", "telefono": "333-1234567", "email": "mario@example.com" }
  ],
  "count": 1
}</code></pre>

<hr>

<!-- ===================== CREATE ===================== -->
<h3>4. Crea contatto</h3>
<p>Inserisce un nuovo contatto. Il body deve essere JSON.</p>
<p><span class="badge post">POST</span> <code>?action=create</code></p>

<h4>Body JSON</h4>
<table>
    <thead><tr><th>Campo</th><th>Tipo</th><th>Obbligatorio</th><th>Descrizione</th></tr></thead>
    <tbody>
        <tr><td><code>nome</code></td><td>string</td><td>sì</td><td>Nome del contatto</td></tr>
        <tr><td><code>cognome</code></td><td>string</td><td>sì</td><td>Cognome</td></tr>
        <tr><td><code>telefono</code></td><td>string</td><td>no</td><td>Numero di telefono</td></tr>
        <tr><td><code>email</code></td><td>string</td><td>no</td><td>Indirizzo email</td></tr>
    </tbody>
</table>

<h4>Esempio</h4>
<pre><code class="lang-bash">curl -X POST "http://bosco.altervista.org?action=create" \
     -H "Content-Type: application/json" \
     -d '{"nome":"Giulia","cognome":"Neri","email":"giulia@example.com"}'</code></pre>

<h4>Risposta 201 JSON</h4>
<pre><code class="lang-json">{
  "message": "Contatto creato",
  "id": 5
}</code></pre>

<h4>Errori</h4>
<table>
    <thead><tr><th>Codice</th><th>Messaggio</th></tr></thead>
    <tbody>
        <tr><td><code>400</code></td><td>nome e cognome sono obbligatori</td></tr>
    </tbody>
</table>

<hr>

<!-- ===================== UPDATE ===================== -->
<h3>5. Modifica contatto</h3>
<p>Aggiorna uno o più campi di un contatto esistente. Il body deve essere JSON.</p>
<p><span class="badge put">PUT</span> <code>?action=update&amp;id={id}</code></p>

<h4>Parametri query string</h4>
<table>
    <thead><tr><th>Parametro</th><th>Tipo</th><th>Obbligatorio</th><th>Descrizione</th></tr></thead>
    <tbody>
        <tr><td><code>id</code></td><td>int</td><td>sì</td><td>ID del contatto da modificare</td></tr>
    </tbody>
</table>

<h4>Body JSON <em>(almeno un campo)</em></h4>
<table>
    <thead><tr><th>Campo</th><th>Tipo</th><th>Obbligatorio</th></tr></thead>
    <tbody>
        <tr><td><code>nome</code></td><td>string</td><td>no</td></tr>
        <tr><td><code>cognome</code></td><td>string</td><td>no</td></tr>
        <tr><td><code>telefono</code></td><td>string</td><td>no</td></tr>
        <tr><td><code>email</code></td><td>string</td><td>no</td></tr>
    </tbody>
</table>

<h4>Esempio</h4>
<pre><code class="lang-bash">curl -X PUT "http://bosco.altervista.org?action=update&amp;id=1" \
     -H "Content-Type: application/json" \
     -d '{"telefono":"333-9998877"}'</code></pre>

<h4>Risposta 200 JSON</h4>
<pre><code class="lang-json">{
  "message": "Contatto aggiornato"
}</code></pre>

<h4>Errori</h4>
<table>
    <thead><tr><th>Codice</th><th>Messaggio</th></tr></thead>
    <tbody>
        <tr><td><code>400</code></td><td>Parametro id mancante</td></tr>
        <tr><td><code>400</code></td><td>Nessun campo da aggiornare</td></tr>
        <tr><td><code>404</code></td><td>Contatto non trovato o nessuna modifica</td></tr>
    </tbody>
</table>

<hr>

<!-- ===================== DELETE ===================== -->
<h3>6. Elimina contatto</h3>
<p>Elimina un contatto tramite <code>id</code>.</p>
<p><span class="badge delete">DELETE</span> <code>?action=delete&amp;id={id}</code></p>

<h4>Parametri query string</h4>
<table>
    <thead><tr><th>Parametro</th><th>Tipo</th><th>Obbligatorio</th><th>Descrizione</th></tr></thead>
    <tbody>
        <tr><td><code>action</code></td><td>string</td><td>sì</td><td>Valore: <code>delete</code></td></tr>
        <tr><td><code>id</code></td><td>int</td><td>sì</td><td>ID del contatto</td></tr>
    </tbody>
</table>

<h4>Esempio</h4>
<pre><code class="lang-bash">curl -X DELETE "http://bosco.altervista.org?action=delete&amp;id=1"</code></pre>

<h4>Risposta 200 JSON</h4>
<pre><code class="lang-json">{
  "message": "Contatto eliminato"
}</code></pre>

<h4>Errori</h4>
<table>
    <thead><tr><th>Codice</th><th>Messaggio</th></tr></thead>
    <tbody>
        <tr><td><code>400</code></td><td>Parametro id mancante</td></tr>
        <tr><td><code>404</code></td><td>Contatto non trovato</td></tr>
    </tbody>
</table>

<hr>

<!-- ===================== ERRORI GENERALI ===================== -->
<h2>Errori generali</h2>
<table>
    <thead><tr><th>Codice</th><th>Quando</th></tr></thead>
    <tbody>
        <tr><td><code>400</code></td><td>Azione non riconosciuta o dati mancanti</td></tr>
        <tr><td><code>500</code></td><td>Errore di connessione al database</td></tr>
    </tbody>
</table>

<h4>Risposta 400 su azione invalida</h4>
<pre><code class="lang-json">{
  "error": "Azione non valida",
  "actions": ["list", "get", "search", "create", "update", "delete", "help"]
}</code></pre>

</body>
</html>
