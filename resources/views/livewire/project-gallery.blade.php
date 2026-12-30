<div>
    @if(count($projetos))
        @php
            $slugsAnalise = ['ia-e-desenvolvimento', 'analise-citi-bike', 'dashboard-ecommerce'];
            $projetosDesenvolvimento = array_values(array_filter($projetos, fn ($projeto) => !in_array($projeto['slug'], $slugsAnalise, true)));
            $projetosAnalise = array_values(array_filter($projetos, fn ($projeto) => in_array($projeto['slug'], $slugsAnalise, true)));
        @endphp

        <h3 class="reveal label-mono text-mutedDim">Desenvolvimento</h3>
        <div class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach($projetosDesenvolvimento as $project)
                <x-project-card :project="$project" :accent="['sun', 'pink', 'aqua', 'violet'][$loop->index % 4]" />
            @endforeach
        </div>

        @if(count($projetosAnalise))
            <h3 class="reveal label-mono mt-16 text-mutedDim">Análise de dados</h3>
            <div class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($projetosAnalise as $project)
                    <x-project-card :project="$project" :accent="['aqua', 'violet', 'sun', 'pink'][$loop->index % 4]" />
                @endforeach
            </div>
        @endif
    @else
        <div class="rounded-3xl border border-dashed border-ink/20 bg-white/70 p-8 text-center text-sm text-muted">
            Ainda não há projetos cadastrados no banco de dados.
        </div>
    @endif
</div>
