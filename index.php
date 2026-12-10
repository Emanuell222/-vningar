if(isset($ _SESSION["logged_in"])) {

// Om vi är inloggade:

Snamn = $ _SESSION ["name"];

echo "Välkommen namn";
12 } else {
// Om vi inte är inloggade:
namn = $_GET ["name"];
inmatat_lösenord = $_GET[ "password" ];
if(isset($_GET ["password" ]))
if($inmatat_lösenord == $rätt_lösenord) f
$ _SESSION["logged_in"] = true;
_SESSION ["name"] = $namn;
} else {
echo "Fel lösenord.";
 }