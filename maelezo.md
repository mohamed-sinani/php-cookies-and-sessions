
## Mfano wa Session ya PHP

Mfano huu unaonyesha jinsi ya kutumia session kwenye PHP:

1. **Anza session**: `session_start()` lazima iitwe mwanzoni mwa script ili kuwezesha usimamizi wa session.
2. **Weka vigezo vya session**: Unaweza kuhifadhi data ya mtumiaji kwenye array ya `$_SESSION`.
3. **Onyesha vigezo vya session**: Chukua na uonyeshe data ya session kwa kutumia `$_SESSION`.
4. **Maliza session**: Tumia `session_destroy()` kumaliza session na kufuta data zote za session (imekomentwa kwenye code).

### Code

```php
<?php
session_start();
$_SESSION['username'] = 'student';
$_SESSION['role'] = 'teacher';
echo 'Username: ' . $_SESSION['username'] . "<br>";
echo 'Role: ' . $_SESSION['role'] . "<br>";
// session_destroy();
?>
```
## Kuelewa Cookies na Sessions katika PHP

Mwongozo huu unafafanua kwa kina kuhusu cookies na sessions, jinsi zinavyofanya kazi, na jinsi ya kuzitengeneza kwenye PHP. Hakuna maarifa ya awali yanayohitajika.

### 1. Cookies

**Cookie** ni kipande kidogo cha data kinachohifadhiwa kwenye kompyuta ya mtumiaji na tovuti. Cookies hutumika kuhifadhi taarifa kama vile jina la mtumiaji, mapendeleo, au hali ya kuingia.

#### Jinsi ya Kutengeneza Cookie

Kutumia PHP, unaweza kutengeneza cookie kwa kutumia `setcookie()`.

```php
<?php
// Tengeneza cookie
setcookie("jina", "student", time() + 3600); // Cookie itadumu kwa saa 1

// Soma cookie
if(isset($_COOKIE["jina"])) {
	echo "Jina la mtumiaji ni: " . $_COOKIE["jina"];
} else {
	echo "Cookie haipo.";
}
?>
```

**Maelezo ya Kazi:**
- `setcookie("jina", "student", time() + 3600);` inatengeneza cookie inayoitwa "jina" yenye thamani "student" na muda wa kuisha baada ya saa moja.
- `$_COOKIE["jina"]` inasoma cookie.
- `isset()` inakagua kama cookie ipo.

#### Kufuta Cookie

```php
<?php
// Futa cookie
setcookie("jina", "", time() - 3600);
?>
```

### 2. Sessions

**Session** ni njia ya kuhifadhi data kwa mtumiaji wakati wa kutembelea tovuti. Tofauti na cookie, data ya session huhifadhiwa kwenye server.

#### Jinsi ya Kutengeneza Session

```php
<?php
// Anza session
session_start();

// Weka vigezo vya session
$_SESSION['username'] = 'student';
$_SESSION['role'] = 'teacher';

// Onyesha vigezo vya session
echo 'Username: ' . $_SESSION['username'] . "<br>";
echo 'Role: ' . $_SESSION['role'] . "<br>";

// Mfano wa kumaliza session
// session_destroy();
?>
```

**Maelezo ya Kazi:**
- `session_start()` lazima iitwe mwanzoni.
- `$_SESSION['username']` na `$_SESSION['role']` ni vigezo vya session.
- `session_destroy()` inamaliza session na kufuta data.

#### Kufuta Session

```php
<?php
session_start();
session_destroy();
?>
```

### Tofauti Kati ya Cookie na Session

- Cookie huhifadhi data kwenye kompyuta ya mtumiaji, session huhifadhi data kwenye server.
- Cookie inaweza kusomwa na kuandikwa na mtumiaji, session ni salama zaidi.
- Cookie ina muda wa kuisha, session inaisha ukifunga browser au ukitumia `session_destroy()`.

### Matumizi ya Kawaida

- Cookie: Kuhifadhi mapendeleo ya mtumiaji, hali ya kuingia, n.k.
- Session: Kuhifadhi data muhimu kama login, shopping cart, n.k.

### Hitimisho

Kwa kutumia mifano na maelezo haya, unaweza kutengeneza na kutumia cookies na sessions kwenye PHP bila maarifa ya awali.

---

#### Code ya Cookie (cookies.php)

```php
<?php
// Tengeneza cookie
setcookie("jina", "student", time() + 3600);

// Soma cookie
if(isset($_COOKIE["jina"])) {
	echo "Jina la mtumiaji ni: " . $_COOKIE["jina"];
} else {
	echo "Cookie haipo.";
}

// Futa cookie
// setcookie("jina", "", time() - 3600);
?>
```

#### Code ya Session (Session.php)

```php
<?php
// Anza session
session_start();
// Weka vigezo vya session
$_SESSION['username'] = 'student';
$_SESSION['role'] = 'teacher';
// Onyesha vigezo vya session
echo 'Username: ' . $_SESSION['username'] . "<br>";
echo 'Role: ' . $_SESSION['role'] . "<br>";
// Mfano wa kumaliza session
// session_destroy();
?>
```
