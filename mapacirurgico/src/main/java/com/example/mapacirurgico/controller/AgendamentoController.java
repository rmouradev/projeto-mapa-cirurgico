package com.example.mapacirurgico.controller;

import com.example.mapacirurgico.model.Agendamento;
import com.example.mapacirurgico.service.AgendamentoService;
import org.springframework.beans.factory.annotation.Autowired;
import org.springframework.format.annotation.DateTimeFormat;
import org.springframework.http.HttpStatus;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;
import java.time.LocalDate;
import java.util.List;

@RestController
@RequestMapping("/api/agendamentos")
public class AgendamentoController {

    @Autowired
    private AgendamentoService service;

    @PostMapping
    public ResponseEntity<?> agendar(@RequestBody Agendamento agendamento) {
        try {
            Agendamento novoAgendamento = service.agendarCirurgia(agendamento);
            return ResponseEntity.status(HttpStatus.CREATED).body(novoAgendamento);
        } catch (RuntimeException e) {
            // Captura erros de validação (ex: conflito de horário) e devolve HTTP 400 Bad Request
            return ResponseEntity.badRequest().body(e.getMessage());
        }
    }

    // Endpoint principal para alimentar o painel visual do Mapa Cirúrgico
    // Exemplo de chamada: GET /api/agendamentos/mapa?data=2026-06-01
    @GetMapping("/mapa")
    public ResponseEntity<List<Agendamento>> obterMapaDiario(
            @RequestParam("data") @DateTimeFormat(iso = DateTimeFormat.ISO.DATE) LocalDate data) {
        List<Agendamento> mapa = service.obterMapaPorData(data);
        return ResponseEntity.ok(mapa);
    }

    @PutMapping("/{id}/status")
    public ResponseEntity<?> alterarStatus(@PathVariable Long id, @RequestParam String novoStatus) {
        try {
            Agendamento atualizado = service.alterarStatus(id, novoStatus);
            return ResponseEntity.ok(atualizado);
        } catch (RuntimeException e) {
            return ResponseEntity.badRequest().body(e.getMessage());
        }
    }
}