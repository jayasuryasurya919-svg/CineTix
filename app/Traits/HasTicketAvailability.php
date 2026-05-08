<?php

namespace App\Traits;

use App\Models\Jadwal;
use App\Services\BookingService;
use Illuminate\Support\Collection;

/**
 * Trait for handling ticket availability operations.
 */
trait HasTicketAvailability
{
    /**
     * Booking service instance.
     *
     * @var BookingService|null
     */
    protected ?BookingService $bookingService = null;

    /**
     * Get booking service instance.
     *
     * @return BookingService
     */
    protected function getBookingService(): BookingService
    {
        if ($this->bookingService === null) {
            $this->bookingService = app(BookingService::class);
        }

        return $this->bookingService;
    }

    /**
     * Get ticket class multiplier.
     *
     * @param string $kelas
     * @return float
     */
    protected function kelasMultiplier(string $kelas): float
    {
        return $this->getBookingService()->getKelasMultiplier($kelas);
    }

    /**
     * Get available ticket classes.
     *
     * @return array
     */
    protected function ticketClasses(): array
    {
        return $this->getBookingService()->getTicketClasses();
    }

    /**
     * Build availability data for a schedule.
     *
     * @param Jadwal $jadwal
     * @param Collection|null $bookedRows
     * @return array
     */
    protected function buildJadwalAvailability(Jadwal $jadwal, ?Collection $bookedRows = null): array
    {
        return $this->getBookingService()->buildAvailability($jadwal, $bookedRows);
    }

    /**
     * Build class statistics for a schedule.
     *
     * @param Jadwal $jadwal
     * @param int $remaining
     * @return Collection
     */
    protected function buildKelasStats(Jadwal $jadwal, int $remaining): Collection
    {
        return $this->getBookingService()->buildKelasStats($jadwal, $remaining);
    }

    /**
     * Attach availability data to a collection of schedules.
     *
     * @param Collection $jadwals
     * @return Collection
     */
    protected function attachAvailability(Collection $jadwals): Collection
    {
        return $this->getBookingService()->attachAvailabilityToCollection($jadwals);
    }

    /**
     * Check if ticket class is valid.
     *
     * @param string $kelas
     * @return bool
     */
    protected function isValidTicketClass(string $kelas): bool
    {
        return $this->getBookingService()->isValidKelas($kelas);
    }

    /**
     * Normalize ticket class name.
     *
     * @param string $kelas
     * @return string
     */
    protected function normalizeTicketClass(string $kelas): string
    {
        return $this->getBookingService()->normalizeKelas($kelas);
    }
}
