# API Contatti — Documentazione

**File:** `index.php`
**Database:** `my_bosco` · tabella `contatti`
**Base URL:** `http://bosco.altervista.org/index.php`

---

## Parametro globale: `mode`

Ogni endpoint accetta il parametro opzionale `mode` per scegliere il formato della risposta.

| `mode` | Formato risposta        |
|--------|-------------------------|
| `1`    | JSON *(default)*        |
| `0`    | XML                     |

---

## Endpoints

### 1. Lista completa

Restituisce tutti i contatti ordinati per cognome e nome.

```php
GET ?action=list
```

#### Parametri query string

| Parametro | Tipo   | Obbligatorio | Descrizione              |
|-----------|------  |:------------:|--------------------------|
| `action`  | string | si           | Valore: `list`           |
| `mode`    | int    | no           | `0`/`NULL`=JSON, `1`=XML |

**API call:**

```bash
# Lista completa in JSON
curl "http://bosco.altervista.org/index.php?action=list"

# Lista completa in XML
curl "http://bosco.altervista.org/index.php?action=list&mode=1"
```

#### Risposta 200 JSON

```json
{
  "data": [
    { "id": 1, "nome": "Mario", "cognome": "Rossi", "telefono": "333-1234567", "email": "mario@example.com" }
  ],
  "count": 1
}
```

**Risposta 200 XML:**

```xml
<response>
  <data>
    <item>
      <id>1</id>
      <nome>Mario</nome>
      <cognome>Rossi</cognome>
      <telefono>333-1234567</telefono>
      <email>mario@example.com</email>
    </item>
  </data>
  <count>1</count>
</response>
```

---

### 2. Singolo contatto

Restituisce un contatto tramite il suo `id`.

```php
GET ?action=get&id={id}
```

**Parametri query string:**

| Parametro | Tipo   | Obbligatorio | Descrizione              |
|-----------|--------|:------------:|--------------------------|
| `action`  | string | si           | Valore: `get`            |
| `id`      | int    | si           | ID del contatto          |
| `mode`    | int    | no           | `0`=XML, `1`=JSON        |

**API call:**

```bash
# Singolo contatto JSON 
curl "http://bosco.altervista.org/index.php?action=get&id=1"
```

**Risposta 200 JSON:**

```json
{
  "id": 1,
  "nome": "Mario",
  "cognome": "Rossi",
  "telefono": "333-1234567",
  "email": "mario@example.com"
}
```

**Errori:**

| Codice | Messaggio                    |
|--------|------------------------------|
| `400`  | `Parametro id mancante`      |
| `404`  | `Contatto non trovato`       |

---

### 3. Ricerca

Cerca contatti per nome o cognome (ricerca parziale, case-insensitive).

```php
GET ?action=search&q={testo}
```

**Parametri query string:**

| Parametro | Tipo   | Obbligatorio | Descrizione              |
|-----------|--------|:------------:|--------------------------|
| `action`  | string | si           | Valore: `search`         |
| `q`       | string | si           | Testo da cercare         |
| `mode`    | int    | no           | `0`=XML, `1`=JSON        |

**API call:**

```bash
# Ricerca
curl "http://bosco.altervista.org/index.php?action=search&q=mario"
```

**Risposta 200 JSON:**

```json
{
  "data": [
    { "id": 2, "nome": "Anna", "cognome": "Verdi", "telefono": "347-9876543", "email": "anna@example.com" }
  ],
  "count": 1
}
```

---

### 4. Crea contatto

Inserisce un nuovo contatto. Il body deve essere JSON.

```php
POST ?action=create
Content-Type: application/json
```

**Body JSON:**

| Campo      | Tipo   | Obbligatorio | Descrizione       |
|------------|--------|:------------:|-------------------|
| `nome`     | string | si           | Nome del contatto |
| `cognome`  | string | si           | Cognome           |
| `telefono` | string | no           | Numero di telefono|
| `email`    | string | no           | Indirizzo email   |

**Esempio body:**

```json
{
  "nome": "Giulia",
  "cognome": "Neri",
  "telefono": "340-1122334",
  "email": "giulia@example.com"
}
```

**API call:**

```bash
# Crea
curl -X POST "http://bosco.altervista.org/index.php?action=create" \
     -H "Content-Type: application/json" \
     -d '{"nome":"Giulia","cognome":"Neri","email":"giulia@example.com"}'
```

**Risposta 201 JSON:**

```json
{
  "message": "Contatto creato",
  "id": 5
}
```

**Errori:**

| Codice | Messaggio                          |
|--------|------------------------------------|
| `400`  | `nome e cognome sono obbligatori`  |

---

### 5. Modifica contatto

Aggiorna uno o più campi di un contatto esistente. Il body deve essere JSON.

```php
PUT ?action=update&id={id}
Content-Type: application/json
```

**Parametri query string:**

| Parametro | Tipo | Obbligatorio | Descrizione     |
|-----------|------|:------------:|-----------------|
| `id`      | int  | si           | ID del contatto |

**Body JSON** *(almeno un campo)*:

| Campo      | Tipo   | Obbligatorio |
|------------|--------|:------------:|
| `nome`     | string | no           |
| `cognome`  | string | no           |
| `telefono` | string | no           |
| `email`    | string | no           |

**Esempio body:**

```json
{
  "telefono": "333-9998877"
}
```

**API call:**

```bash
# Elimina
curl -X DELETE "http://bosco.altervista.org/index.php?action=delete&id=1"
```

**Risposta 200 JSON:**

```json
{
  "message": "Contatto aggiornato"
}
```

**Errori:**

| Codice | Messaggio                                 |
|--------|-------------------------------------------|
| `400`  | `Parametro id mancante`                   |
| `400`  | `Nessun campo da aggiornare`              |
| `404`  | `Contatto non trovato o nessuna modifica` |

---

### 6. Elimina contatto

Elimina un contatto tramite `id`.

```php
DELETE ?action=delete&id={id}
```

**Parametri query string:**

| Parametro | Tipo   | Obbligatorio | Descrizione     |
|-----------|--------|:------------:|-----------------|
| `action`  | string | si           | Valore: `delete`|
| `id`      | int    | si           | ID del contatto |

**Risposta 200 JSON:**

```json
{
  "message": "Contatto eliminato"
}
```

**Errori:**

| Codice | Messaggio                |
|--------|--------------------------|
| `400`  | `Parametro id mancante`  |
| `404`  | `Contatto non trovato`   |

---

## Errori generali

| Codice | Quando                                  |
|--------|-----------------------------------------|
| `400`  | Azione non riconosciuta o dati mancanti |
| `500`  | Errore di connessione al database       |

**Risposta 400 su azione invalida:**

```json
{
  "error": "Azione non valida",
  "actions": ["list", "get", "search", "create", "update", "delete"]
}
```
