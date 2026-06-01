package com.example.mapacirurgico.service;

import com.example.mapacirurgico.model.Sala;
import com.example.mapacirurgico.repository.SalaRepository;
import org.springframework.beans.factory.annotation.Autowired;
import org.springframework.stereotype.Service;
import java.util.List;

@Service
public class SalaService {

    @Autowired
    private SalaRepository repository;

    public Sala salvar(Sala sala) {
        return repository.save(sala);
    }

    public List<Sala> listarAtivas() {
        return repository.findByStatus("DISPONIVEL");
    }

    public Sala atualizarStatus(Integer idSala, String novoStatus) {
        Sala sala = repository.findById(idSala)
                .orElseThrow(() -> new RuntimeException("Sala não encontrada com o ID: " + idSala));
        sala.setStatus(novoStatus);
        return repository.save(sala);
    }
}