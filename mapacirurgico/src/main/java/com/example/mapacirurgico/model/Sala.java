package com.example.mapacirurgico.model;

import jakarta.persistence.*;
import lombok.Data;

@Entity
@Table(name = "sala")
@Data
public class Sala {

    @Id
    @GeneratedValue(strategy = GenerationType.IDENTITY)
    @Column(name = "id_sala")
    private Integer idSala;

    @Column(nullable = false, length = 50)
    private String descricao;

    @Column(nullable = false, length = 20)
    private String status = "DISPONIVEL";
}