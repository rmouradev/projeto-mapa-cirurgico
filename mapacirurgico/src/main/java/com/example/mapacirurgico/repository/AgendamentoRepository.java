package com.example.mapacirurgico.repository;

import com.example.mapacirurgico.model.Agendamento;
import org.springframework.data.jpa.repository.JpaRepository;
import org.springframework.data.jpa.repository.Query;
import org.springframework.data.repository.query.Param;
import org.springframework.stereotype.Repository;
import java.time.LocalDateTime;
import java.util.List;

@Repository
public interface AgendamentoRepository extends JpaRepository<Agendamento, Long> {

    // 1. Busca todas as cirurgias agendadas entre o início e o fim do dia selecionado
    List<Agendamento> findByDataHoraInicioBetweenOrderByDataHoraInicioAsc(LocalDateTime inicio, LocalDateTime fim);

    // 2. Busca cirurgias por status específico (ex: ver o que está "EM_ANDAMENTO")
    List<Agendamento> findByStatus(String status);

    // 3. Validação de conflito de horário: Verifica se já existe alguma cirurgia na mesma sala 
    // que se sobreponha ao horário que o usuário está tentando agendar.
    @Query("SELECT COUNT(a) > 0 FROM Agendamento a " +
           "WHERE a.sala.idSala = :idSala " +
           "AND a.status <> 'CANCELADO' " +
           "AND (:inicio < a.dataHoraFim AND :fim > a.dataHoraInicio)")
    boolean existsOverlappingAgendamento(@Param("idSala") Integer idSala, 
                                         @Param("inicio") LocalDateTime inicio, 
                                         @Param("fim") LocalDateTime fim);
}