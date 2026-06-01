package com.example.mapacirurgico.service;

import com.example.mapacirurgico.model.Paciente;
import com.example.mapacirurgico.repository.PacienteRepository;
import org.springframework.beans.factory.annotation.Autowired;
import org.springframework.stereotype.Service;
import java.util.Optional;

@Service
public class PacienteService {

    @Autowired
    private PacienteRepository repository;

    public Paciente salvar(Paciente paciente) {
        return repository.save(paciente);
    }

    public Optional<Paciente> buscarPorProntuario(Long registroAtendimento) {
        return repository.findById(registroAtendimento);
    }
}