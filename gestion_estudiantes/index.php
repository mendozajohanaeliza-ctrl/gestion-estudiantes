<?php
/**
 * Clase Estudiante
 * Representa a un alumno dentro del sistema académico.
 */
class Estudiante {
    // Atributos (Propiedades)
    public $nombre;
    public $matricula;
    private $calificaciones = []; // Usamos private para proteger los datos

    /**
     * Constructor: Se ejecuta al instanciar el objeto.
     * @param string $nombre
     * @param string $matricula
     */
    public function __construct($nombre, $matricula) {
        $this->nombre = $nombre;
        $this->matricula = $matricula;
    }

    /**
     * Método para agregar una nota al array de calificaciones
     * @param float $nota
     */
    public function agregarCalificacion($nota) {
        if ($nota >= 0 && $nota <= 10) {
            $this->calificaciones[] = $nota;
            echo "Nota $nota agregada a {$this->nombre}.<br>";
        } else {
            echo "Error: La nota $nota no es válida.<br>";
        }
    }

    /**
     * Método para calcular el promedio de notas
     * @return float
     */
    public function obtenerPromedio() {
        if (count($this->calificaciones) === 0) return 0;
        
        $suma = array_sum($this->calificaciones);
        return $suma / count($this->calificaciones);
    }

    /**
     * Método para determinar el estado académico
     * @return string
     */
    public function obtenerEstado() {
        $promedio = $this->obtenerPromedio();
        return ($promedio >= 6) ? "APROBADO" : "REPROBADO";
    }
}

// --- PROGRAMA PRINCIPAL (Instanciación y Pruebas) ---

echo "<h1>Sistema de Gestión de Estudiantes</h1>";

// 1. Instanciación de objetos
$estudiante1 = new Estudiante("Ana García", "AG2024-01");
$estudiante2 = new Estudiante("Luis Torres", "LT2024-02");

// 2. Uso de métodos para el estudiante 1
$estudiante1->agregarCalificacion(8.5);
$estudiante1->agregarCalificacion(9.0);
$estudiante1->agregarCalificacion(7.2);

// 3. Uso de métodos para el estudiante 2
$estudiante2->agregarCalificacion(4.0);
$estudiante2->agregarCalificacion(5.5);

// 4. Mostrar Resultados
echo "<h3>Resultados Finales:</h3>";
echo "Estudiante: " . $estudiante1->nombre . " | Promedio: " . $estudiante1->obtenerPromedio() . " | Estado: <strong>" . $estudiante1->obtenerEstado() . "</strong><br>";
echo "Estudiante: " . $estudiante2->nombre . " | Promedio: " . $estudiante2->obtenerPromedio() . " | Estado: <strong>" . $estudiante2->obtenerEstado() . "</strong>";
?>