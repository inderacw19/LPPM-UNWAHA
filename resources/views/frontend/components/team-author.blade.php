```blade id="1zyqbx"
<div class="card-hki mb-6">

    <div class="card-title">
        {{ $title ?? 'Tim Penulis / Pencipta' }}
    </div>

    <div id="tim-pencipta" class="space-y-4"></div>

    <button type="button"
        id="addPencipta"
        class="btn-outline mt-4">

        + Tambah Penulis

    </button>

</div>

<script>
    window.dosens = @json($dosens ?? []);
</script>
```
