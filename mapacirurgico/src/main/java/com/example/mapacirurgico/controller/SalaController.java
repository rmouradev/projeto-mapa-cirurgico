package com.example.mapacirurgico.controller;

import com.example.mapacirurgico.model.Sala;
import com.example.mapacirurgico.service.SalaService;
import org.springframework.beans.factory.annotation.Autowired;
import org.springframework.http.HttpStatus;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;
import java.util.List;

@RestController
@RequestMapping("/api/salas")
public class SalaController {

    @Autowired
    private SalaService service;

    @PostMapping
    public ResponseEntity<Sala> criar(@RequestBody Sala sala) {
        Sala novaSala = service.salvar(sala);
        return ResponseEntity.status(HttpStatus.CREATED).body(novaSala);
    }

    @GetMapping("/ativas")
    public ResponseEntity<List<Sala>> listarAtivas() {
        List<Sala> salas = service.listarAtivas();
        return ResponseEntity.ok(salas);
    }

    @PutMapping("/{id}/status")
    public ResponseEntity<Sala> atualizarStatus(@PathVariable Integer id, @RequestParam String novoStatus) {
        Sala salaAtualizada = service.atualizarStatus(id, novoStatus);
        return ResponseEntity.ok(salaAtualizada);
    }
}