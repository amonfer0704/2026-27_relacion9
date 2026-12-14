<?php 
/**
 * Clase RegistroTexto que guarda un texto y la fecha y hora en la que se escribió
 * No tiene métodos set porque los valores no se pueden cambiar
 * Tiene deshabilitada la sobrecarga
 */
class RegistroTexto{

    /**
     * Variable $_cadena que guarda la cadena escrita por el usuario
     * Variable $_fecha_hora que guarda la fecha y hora en la que se escribió la cadena
     *
     * @var string
     * @var datetime
     */
    private string $_cadena;
    private datetime $_fecha_hora;

    /**
     * Constructor que guarda la cadena y pone como fecha y hora la del sistema
     *
     * @param string $cadena Texto registrado
     */
    public function __construct(string $cadena)
    {
        $this->_cadena = $cadena;
        $this->_fecha_hora = new DateTime();
    }

    /**
     * Getters
     *
     * @return string
     */
    public function getCadena(): string{
        return $this->_cadena;
    }

    public function getFechaHora(): DateTime{
        return $this->_fecha_hora;
    }

    /**
     * Métodos mágicos deshabilitados 
     *
     * @param string $name
     * @param mixed $value
     */
    public function __set(string $name, mixed $value)
    {
        throw new \Exception("No existe la propiedad $name");
    }

    public function __get(string $name)
    {
        throw new \Exception("No existe la propiedad $name");
    }

    public function __isset(string $name)
    {
        throw new \Exception("No existe la propiedad $name");
    }

    public function __unset(string $name)
    {
        throw new \Exception("No existe la propiedad $name");
    }
}