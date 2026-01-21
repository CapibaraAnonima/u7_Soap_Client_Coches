<?php

class client
{
    private $instance;

    public function __construct()
    {
        $params = [
            'location' => 'https://amarole736.page.gd/u7_soap_exercise/server/server.php',
            'uri' => 'https://amarole736.page.gd/u7_soap_exercise/server/server.php',
            'trace' => 1
        ];
        $this->instance = new SoapClient(null, $params);

        // Set SOAP header for authentication
        $auth_params = new stdClass();
        $auth_params->username = 'soap';
        $auth_params->password = 'exercise';

        $header_params = new SoapVar($auth_params, SOAP_ENC_OBJECT);
        $header = new SoapHeader('https://amarole736.page.gd/u7_soap_exercise/server/server.php', 'authenticate', $header_params);
        $this->instance->__setSoapHeaders([$header]);
    }

    public function obtenerMarcasUrl()
    {
        return $this->instance->__soapCall('obtenerMarcasUrl', []);
    }

    public function obtenerMarcasModelo($marcaId)
    {
        return $this->instance->__soapCall('obtenerMarcasModelo', [['marca' => $marcaId]]);
    }
}

$client = new client();
