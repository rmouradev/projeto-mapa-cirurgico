package com.example.mapacirurgico.repository;

import com.example.mapacirurgico.model.Paciente;
import org.springframework.data.jpa.repository.JpaRepository;
import org.springframework.stereotype.Repository;

@Repository
public interface PacienteRepository extends JpaRepository<Paciente, Long> {
    // Métodos CRUD básicos já estão inclusos automaticamente
}