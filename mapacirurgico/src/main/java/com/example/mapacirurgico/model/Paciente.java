package com.example.mapacirurgico.model;

import jakarta.persistence.Column;
import jakarta.persistence.Entity;
import jakarta.persistence.Id;
import jakarta.persistence.Table;
import lombok.Data;
import java.time.LocalDate;

@Entity
@Table(name = "paciente")
@Data
public class Paciente {

    @Id
    @Column(name = "registro_atendimento")
    private Long registroAtendimento;

    @Column(name = "nome_paciente", nullable = false, length = 150)
    private String nomePaciente;

    @Column(name = "data_nascimento", nullable = false)
    private LocalDate dataNascimento;
}