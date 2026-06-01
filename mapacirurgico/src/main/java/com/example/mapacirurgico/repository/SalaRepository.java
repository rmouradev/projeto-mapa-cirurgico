package com.example.mapacirurgico.repository;

import com.example.mapacirurgico.model.Sala;
import org.springframework.data.jpa.repository.JpaRepository;
import org.springframework.stereotype.Repository;
import java.util.List;

@Repository
public interface SalaRepository extends JpaRepository<Sala, Integer> {
    
    // O Spring Data gera o SQL automaticamente baseado no nome do método (Derived Query)
    List<Sala> findByStatus(String status);
}