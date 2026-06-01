package com.example.mapacirurgico.service;

import com.example.mapacirurgico.model.Agendamento;
import com.example.mapacirurgico.model.Paciente;
import com.example.mapacirurgico.model.Sala;
import com.example.mapacirurgico.repository.AgendamentoRepository;
import com.example.mapacirurgico.repository.PacienteRepository;
import com.example.mapacirurgico.repository.SalaRepository;
import org.springframework.beans.factory.annotation.Autowired;
import org.springframework.stereotype.Service;
import java.time.LocalDate;
import java.time.LocalDateTime;
import java.util.List;

@Service
public class AgendamentoService {

    @Autowired
    private AgendamentoRepository agendamentoRepository;

    @Autowired
    private PacienteRepository pacienteRepository;

    @Autowired
    private SalaRepository salaRepository;

    public Agendamento agendarCirurgia(Agendamento agendamento) {
        // Rule 1: Verificar se o paciente está cadastrado
        Paciente paciente = pacienteRepository.findById(agendamento.getPaciente().getRegistroAtendimento())
                .orElseThrow(() -> new RuntimeException("Paciente não encontrado. Cadastre o paciente primeiro."));
        
        // Rule 2: Verificar se a sala existe e se está ativa
        Sala sala = salaRepository.findById(agendamento.getSala().getIdSala())
                .orElseThrow(() -> new RuntimeException("Sala cirúrgica não encontrada."));
        
        if (!"DISPONIVEL".equals(sala.getStatus())) {
            throw new RuntimeException("Esta sala não está disponível para uso no momento.");
        }

        // Rule 3: Validar choque de horários na mesma sala
        boolean conflito = agendamentoRepository.existsOverlappingAgendamento(
                sala.getIdSala(), 
                agendamento.getDataHoraInicio(), 
                agendamento.getDataHoraFim()
        );

        if (conflito) {
            throw new RuntimeException("Conflito de Horário: Já existe uma cirurgia ativa nesta sala para o período selecionado.");
        }

        // Associar as entidades validadas e salvar
        agendamento.setPaciente(paciente);
        agendamento.setSala(sala);
        return agendamentoRepository.save(agendamento);
    }

    // Método para gerar o Mapa Cirúrgico Diário
    public List<Agendamento> obterMapaPorData(LocalDate data) {
        LocalDateTime inicioDoDia = data.atStartOfDay();
        LocalDateTime fimDoDia = data.atTime(23, 59, 59);
        return agendamentoRepository.findByDataHoraInicioBetweenOrderByDataHoraInicioAsc(inicioDoDia, fimDoDia);
    }

    public Agendamento alterarStatus(Long idAgendamento, String novoStatus) {
        Agendamento agendamento = agendamentoRepository.findById(idAgendamento)
                .orElseThrow(() -> new RuntimeException("Agendamento não encontrado."));
        agendamento.setStatus(novoStatus);
        return agendamentoRepository.save(agendamento);
    }
}