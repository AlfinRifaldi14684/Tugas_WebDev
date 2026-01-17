<x-layouts.app>
    <section class="max-w-5xl mx-auto py-12 px-6">
        <h1 class="text-3xl font-bold mb-4">
            {{ $event->judul }}
        </h1>

        <img 
            src="{{ asset('storage/' . $event->gambar) }}" 
            alt="{{ $event->judul }}"
            class="w-full h-80 object-cover rounded-xl mb-6"
        >

        <div class="space-y-2 text-lg">
            <p><strong>Lokasi:</strong> {{ $event->lokasi }}</p>
            <p><strong>Tanggal:</strong> {{ $event->tanggal_waktu }}</p>
            <p><strong>Kategori:</strong> {{ $event->kategori->nama ?? '-' }}</p>
            <p><strong>Penyelenggara:</strong> {{ $event->user->name ?? '-' }}</p>
        </div>

        <div class="mt-8">
            <a href="{{ route('home') }}" class="text-blue-600 underline">
                ← Kembali ke Home
            </a>
        </div>
    </section>
    <script>
// code script lain
document.getElementById('confirmCheckout').addEventListener('click', async () => {
      const btn = document.getElementById('confirmCheckout');
      btn.setAttribute('disabled', 'disabled');
      btn.textContent = 'Memproses...';

      // gather items
      const items = [];
      Object.values(tickets).forEach(t => {
        const qty = Number(document.getElementById('qty-' + t.id).value || 0);
        if (qty > 0) items.push({ tiket_id: t.id, jumlah: qty });
      });

      if (items.length === 0) {
        alert('Tidak ada tiket dipilih');
        btn.removeAttribute('disabled');
        btn.textContent = 'Konfirmasi (placeholder)';
        return;
      }

      try {
        const res = await fetch("{{ route('orders.store') }}", {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
          },
          body: JSON.stringify({ event_id: {{ $event->id }}, items })
        });

        if (!res.ok) {
          const text = await res.text();
          throw new Error(text || 'Gagal membuat pesanan');
        }

        const data = await res.json();
        // redirect to orders list
        window.location.href = data.redirect || '{{ route('orders.index') }}';
      } catch (err) {
        console.log(err);
        alert('Terjadi kesalahan saat memproses pesanan: ' + err.message);
        btn.removeAttribute('disabled');
        btn.textContent = 'Konfirmasi (placeholder)';
      }
    });
    
 </script>
</x-layouts.app>
