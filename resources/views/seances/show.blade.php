@extends('layouts.app')

@section('title', 'Reservation - ' . $seance->film->titre)

@section('content')
<section id="movie-info" class="movie-info">
    <div class="movie-poster">
        <img src="{{ $seance->film->affiche }}" alt="{{ $seance->film->titre }}">
    </div>

    <div class="movie-details">
        <h1>{{ $seance->film->titre }}</h1>
        <div class="movie-meta">
            <span class="movie-length">{{ $seance->film->duree }} Minutes</span>
            <span class="movie-genre">{{ $seance->film->genre }}</span>
        </div>
        <div style="margin-top: 1rem;">
            <p><strong>Date & Heure:</strong> {{ \Carbon\Carbon::parse($seance->date_heure)->format('d/m/Y H:i') }}</p>
            <p><strong>Salle:</strong> {{ $seance->salle->nom }}</p>
            <p><strong>Prix:</strong> {{ $seance->prix }} DT par ticket</p>
        </div>
    </div>
</section>

<section id="seat-selection" class="date-time-selection">
    <h2>Select Your Seats</h2>
    
    <div class="screen-container">
        <div class="screen"></div>
        <div class="screen-label">Screen</div>
    </div>

    <div class="seat-map">
        @php
            $rows = range('A', 'H');
            $seatsPerRow = 12;
        @endphp
        @foreach ($rows as $rowLetter)
            <div class="seat-row">
                <div class="seat-label">{{ $rowLetter }}</div>
                @for ($seatNumber = 1; $seatNumber <= $seatsPerRow; $seatNumber++)
                    @php
                        $seatId = $rowLetter . $seatNumber;
                        $seatClass = in_array($seatId, $reservedSeats) ? 'unavailable' : 'available';
                    @endphp
                    <div class="seat {{ $seatClass }}" data-seat-id="{{ $seatId }}"></div>
                @endfor
                <div class="seat-label">{{ $rowLetter }}</div>
            </div>
        @endforeach
    </div>

    <div class="seat-legend">
        <div class="legend-item">
            <div class="seat mini available"></div>
            <span>Available</span>
        </div>
        <div class="legend-item">
            <div class="seat mini selected"></div>
            <span>Selected</span>
        </div>
        <div class="legend-item">
            <div class="seat mini unavailable"></div>
            <span>Unavailable</span>
        </div>
    </div>

    <div class="selected-seats text-center mt-6"></div>

    @auth
        <form action="{{ route('reservations.store') }}" method="POST">
            @csrf
            <input type="hidden" name="seance_id" value="{{ $seance->id }}">
            <input type="hidden" name="sieges_reserves" id="sieges_reserves_input" value="">
            
            <section class="summary-section">
                <div class="order-summary">
                    <h2>Summary</h2>
                    <div class="summary-details">
                        <div class="summary-row">
                            <span>Film</span>
                            <span class="selected-movie">{{ $seance->film->titre }}</span>
                        </div>
                        <div class="summary-row">
                            <span>Date & Heure</span>
                            <span class="selected-date">{{ \Carbon\Carbon::parse($seance->date_heure)->format('d/m/Y H:i') }}</span>
                        </div>
                        <div class="summary-row">
                            <span>Salle</span>
                            <span>{{ $seance->salle->nom }}</span>
                        </div>
                        <div class="summary-row">
                            <span>Prix par ticket</span>
                            <span>{{ $seance->prix }} DT</span>
                        </div>
                        <hr>
                        <div class="summary-row total">
                            <span>Total Amount</span>
                            <span class="total-amount">0.00 DT</span>
                        </div>
                    </div>
                    <button class="payment-button btn-primary full-width disabled" type="submit" id="reserve-button" disabled>
                        Reserve
                    </button>
                </div>
            </section>
        </form>
    @else
        <div style="text-align:center; color:#888; margin-top:2rem;">
            <p>Please <a href="{{ route('auth.login.show') }}">sign in</a> to make a reservation.</p>
        </div>
    @endauth
</section>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const seats = document.querySelectorAll('.seat.available');
    const selectedSeatsElement = document.querySelector('.selected-seats');
    const siegesInput = document.getElementById('sieges_reserves_input');
    const totalAmountElement = document.querySelector('.total-amount');
    const reserveButton = document.getElementById('reserve-button');
    const pricePerTicket = {{ $seance->prix }};

    let selectedSeats = [];

    seats.forEach(seat => {
        seat.addEventListener('click', () => {
            const seatId = seat.getAttribute('data-seat-id');
            
            if (seat.classList.contains('selected')) {
                seat.classList.remove('selected');
                selectedSeats = selectedSeats.filter(id => id !== seatId);
            } else {
                seat.classList.add('selected');
                selectedSeats.push(seatId);
            }
            
            updateSummary();
        });
    });

    function updateSummary() {
        const seatCount = selectedSeats.length;
        const total = seatCount * pricePerTicket;
        
        if (siegesInput) {
            siegesInput.value = selectedSeats.join(',');
        }
        
        if (totalAmountElement) {
            totalAmountElement.textContent = total.toFixed(2) + ' DT';
        }
        
        if (selectedSeatsElement) {
            selectedSeatsElement.textContent = seatCount > 0 
                ? `You've selected ${seatCount} seat${seatCount > 1 ? 's' : ''}: ${selectedSeats.join(', ')}` 
                : 'No seats selected';
        }
        
        if (reserveButton) {
            if (seatCount > 0) {
                reserveButton.removeAttribute('disabled');
                reserveButton.classList.remove('disabled');
            } else {
                reserveButton.setAttribute('disabled', 'disabled');
                reserveButton.classList.add('disabled');
            }
        }
    }

    updateSummary();
});
</script>
@endsection

