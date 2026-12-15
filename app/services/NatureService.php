<?php

class NatureService
{
    private NatureRepository $natureRepository;

    public function __construct(NatureRepository $natureRepository)
    {
        $this->natureRepository = $natureRepository;
    }

    /**
     * Récupérer toutes les natures.
     */
    public function getAll(): array
    {
        return $this->natureRepository->findAll();
    }

    /**
     * Nombre de prescriptions par nature pour une consultation.
     */
    public function getPrescriptionCountsByCommande(int $idCommande): array
    {
        if ($idCommande <= 0) {
            return [];
        }

        return $this->natureRepository->countPrescriptionsByCommande($idCommande);
    }
}
