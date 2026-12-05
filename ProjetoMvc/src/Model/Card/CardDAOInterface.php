<?php

namespace Model\Card;

interface CardDAOInterface {

	public function findById(int $id) : Card;

	public function findByFilters(CardFilters $oCardFilters) : array;

	public function listarCardsPorUsuario(int $iIdUsuario) : array;

	public function cadastrar(Card $oCard) : void;

	public function atualizar(Card $oCard) : void;

	public function deletar(Card $oCard) : void;
}