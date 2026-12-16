@extends('layouts.app')
@section('title', 'Tiket Saya')

@section('content')
<style>
    .eticket-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(330px, 1fr));
        gap: 24px;
        margin-top: 16px;
    }
    .eticket-wrapper {
        display: flex;
        flex-direction: column;
    }
    .eticket-event-heading {
        font-size: 16px;
        font-weight: 800;
        color: #111827;
        margin-bottom: 10px;
        line-height: 1.35;
    }
    .eticket-card {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 16px;
        box-shadow: 0 4px 14px rgba(15, 23, 42, 0.05);
        overflow: hidden;
        display: flex;
        flex-direction: column;
    }
    .eticket-top {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        padding: 18px 20px 14px;
    }
    .eticket-brand {
        font-size: 16px;
        font-weight: 800;
        color: #ff5a1f;
    }
    .eticket-count {
        font-size: 14px;
        font-weight: 700;
        color: #4b5563;
        margin-left: 4px;
    }
    .eticket-booking {
        text-align: right;
    }
    .eticket-booking-label {
        font-size: 11px;
        color: #6b7280;
    }
    .eticket-booking-code {
        font-size: 14px;
        font-weight: 800;
        color: #111827;
        letter-spacing: 0.03em;
    }

    /* Pita kategori dengan lekukan sobekan tiket di kiri & kanan */
    .eticket-ribbon {
        position: relative;
        background: #ff5a1f;
        color: #ffffff;
        text-align: center;
        font-weight: 700;
        font-size: 15px;
        padding: 10px 24px;
        margin: 0 16px;
        border-radius: 6px;
    }
    .eticket-ribbon::before,
    .eticket-ribbon::after {
        content: "";
        position: absolute;
        top: 50%;
        width: 16px;
        height: 16px;
        background: #ffffff;
        border-radius: 50%;
        transform: translateY(-50%);
    }
    .eticket-ribbon::before {
        left: -8px;
    }
    .eticket-ribbon::after {
        right: -8px;
    }

    .eticket-subbar {
        background: #f3f4f6;
        color: #374151;
        font-size: 12px;
        font-weight: 600;
        text-align: center;
        padding: 7px 12px;
        margin: 10px 16px 0;
        border-radius: 6px;
    }

    .eticket-qr-area {
        padding: 18px 20px 16px;
        text-align: center;
        display: flex;
        flex-direction: column;
        align-items: center;
    }
    .eticket-serial {
        font-size: 13px;
        font-weight: 700;
        color: #1f2937;
        letter-spacing: 0.04em;
        margin-bottom: 12px;
    }
    .eticket-qr-canvas {
        width: 185px;
        height: 185px;
        display: block;
    }
    .eticket-unique-code {
        font-size: 14px;
        font-weight: 800;
        color: #111827;
        letter-spacing: 0.06em;
        margin-top: 12px;
    }

    .eticket-details {
        border-top: 1px solid #f1f5f9;
        padding: 14px 20px 18px;
        display: flex;
        flex-direction: column;
        gap: 10px;
        font-size: 13px;
        color: #374151;
    }
    .eticket-detail-row {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        line-height: 1.4;
    }
    .eticket-icon {
        color: #ff5a1f;
        font-weight: 700;
        flex-shrink: 0;
        width: 18px;
        text-align: center;
    }
    .eticket-print-wrap {
        margin-top: 6px;
        padding-top: 10px;
        border-top: 1px dashed #e5e7eb;
    }
    .btn-print-eticket {
        width: 100%;
        padding: 9px 14px;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        text-align: center;
    }

    @media print {
        body.printing-ticket * {
            visibility: hidden;
        }
        body.printing-ticket .eticket-wrapper.print-target,
        body.printing-ticket .eticket-wrapper.print-target * {
            visibility: visible;
        }
        body.printing-ticket .eticket-wrapper.print-target {
            position: fixed;
            left: 50%;
            top: 20px;
            transform: translateX(-50%);
            width: 360px;
        }
        body.printing-ticket .no-print {
            display: none !important;
        }
    }
</style>

<h1>Tiket Saya</h1>

@if ($orders->isEmpty())
    <p class="mut">Belum ada tiket. Pilih event dan beli tiket pertamamu.</p>
    <a class="btn" href="{{ route('events.index') }}">Cari event</a>
@else
    <div class="eticket-grid">
        @foreach ($orders as $o)
            @php
                $expandedTickets = [];
                foreach ($o->items as $item) {
                    $qty = max(1, (int) ($item['qty'] ?? 1));
                    for ($q = 0; $q < $qty; $q++) {
                        $expandedTickets[] = $item['name'];
                    }
                }
                $totalTickets = count($expandedTickets);
                $savedHotelsText = collect($o->saved_hotels ?? [])
                    ->map(fn ($id) => $hotelNames[$id] ?? null)
                    ->filter()
                    ->join(', ') ?: 'belum ada';
            @endphp

            @foreach ($expandedTickets as $idx => $ticketCategory)
                @php
                    $ticketNumber = $idx + 1;
                    $uniqueCode = $o->code . '-' . str_pad($ticketNumber, 2, '0', STR_PAD_LEFT);
                    $serialNumber = 'T' . strtoupper(substr(md5($uniqueCode . $o->event->title), 0, 16));
                    $qrPayload = "PASSLY | {$uniqueCode} | {$o->event->title} | {$ticketCategory}";
                    $elementId = "eticket-{$o->code}-{$ticketNumber}";
                @endphp

                <div class="eticket-wrapper" id="{{ $elementId }}">
                    <div class="eticket-event-heading">
                        {{ $o->event->title }} [{{ $o->event->date->translatedFormat('d M Y') }}]
                    </div>

                    <div class="eticket-card">
                        <div class="eticket-top">
                            <div>
                                <span class="eticket-brand">E-Ticket</span>
                                <span class="eticket-count">{{ $ticketNumber }} of {{ $totalTickets }}</span>
                            </div>
                            <div class="eticket-booking">
                                <div class="eticket-booking-label">Kode Booking</div>
                                <div class="eticket-booking-code">{{ $o->code }}</div>
                            </div>
                        </div>

                        <div class="eticket-ribbon">
                            {{ $ticketCategory }}
                        </div>

                        <div class="eticket-subbar">
                            Tiket #{{ $ticketNumber }} · {{ $o->event->time }}
                        </div>

                        <div class="eticket-qr-area">
                            <div class="eticket-serial">{{ $serialNumber }}</div>
                            <canvas class="eticket-qr-canvas" data-qr="{{ $qrPayload }}"></canvas>
                            <div class="eticket-unique-code">{{ $uniqueCode }}</div>
                        </div>

                        <div class="eticket-details">
                            <div class="eticket-detail-row">
                                <span class="eticket-icon">📅</span>
                                <div>
                                    <b>{{ $o->event->date->translatedFormat('d M Y') }}</b> · {{ $o->event->time }}
                                </div>
                            </div>

                            <div class="eticket-detail-row">
                                <span class="eticket-icon">📍</span>
                                <div>{{ $o->event->location }}</div>
                            </div>

                            <div class="eticket-detail-row">
                                <span class="eticket-icon">🏨</span>
                                <div>
                                    <b>Hotel tersimpan:</b> {{ $savedHotelsText }}
                                </div>
                            </div>

                            <div class="eticket-print-wrap no-print">
                                <button type="button" class="btn btn-print-eticket" onclick="cetakETicket('{{ $elementId }}')">
                                    Cetak Tiket
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        @endforeach
    </div>
@endif

<script src="https://cdn.jsdelivr.net/npm/qrious@4.0.2/dist/qrious.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (typeof QRious === 'undefined') return;

        document.querySelectorAll('.eticket-qr-canvas').forEach(function (canvas) {
            new QRious({
                element: canvas,
                value: canvas.getAttribute('data-qr') || 'PASSLY',
                size: 220,
                level: 'M',
                foreground: '#1e293b',
                background: '#ffffff'
            });
        });
    });

    function cetakETicket(elementId) {
        const target = document.getElementById(elementId);
        if (!target) return;

        document.body.classList.add('printing-ticket');
        target.classList.add('print-target');

        window.print();

        window.onafterprint = function () {
            document.body.classList.remove('printing-ticket');
            target.classList.remove('print-target');
        };
    }
</script>
@endsection