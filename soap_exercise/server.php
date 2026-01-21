<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

class server
{
    private $con;
    private $IsAuthenticated = false;

    public function __construct()
    {
        $this->con = self::connect();
    }

    static function connect()
    {
        try {
            return new PDO(
                /*
                private $host = 'sql302.infinityfree.com';
                private $user = 'if0_40024345';
                private $pass = 'JPfCRlccin';
                private $dbname = 'if0_40024345_sharepost';
                */

                "mysql:host=sql302.infinityfree.com;dbname=if0_40024345_coches",
                "if0_40024345",
                "JPfCRlccin",
                [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
            );
        } catch (PDOException $e) {
            throw new SoapFault("Server", $e->getMessage());
        }
    }

    // SOAP header authentication
    public function authenticate($header_params)
    {
        if (isset($header_params->username, $header_params->password)
            && $header_params->username === 'soap'
            && $header_params->password === 'exercise') {
            $this->IsAuthenticated = true;
            return true;
        }
        echo "<h1> Not authenticated </h1>";
        throw new SoapFault("Auth", "Credenciales incorrectas");
        
    }

    // Marcas -> array de filas de la query (query['marca']...)
    public function obtenerMarcasUrl()
    {
        if (!$this->IsAuthenticated) {
            throw new SoapFault("Auth", "No autenticado");
        }

        $stmt = $this->con->query("SELECT * FROM marcas");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Modelos -> []
    public function obtenerMarcasModelo($params)
    {
        if (!$this->IsAuthenticated) {
            throw new SoapFault("Auth", "No autenticado");
        }

        $marcaId = $params['marca'];

        $stmt = $this->con->prepare("SELECT * FROM modelos WHERE marca = :marca");
        $stmt->execute([':marca' => $marcaId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}


try{
    $server = new SoapServer(null, [
    'uri' => 'https://amarole736.page.gd/u7_soap_exercise/server/server.php'
]);
$server->setClass('server');
$server->handle();

}catch(SoapFault $fault){
    echo "$e";
}
