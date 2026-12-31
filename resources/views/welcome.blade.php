
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="description"
        content="Ateliê Criativo Personalizados: encontre ideias para presentes e solicite seu pedido personalizado.">

    <title>Ateliê Criativo | Personalizados</title>

    <link rel="stylesheet" href="{{ asset('css/atelie.css') }}">

    <script src="{{ asset('js/atelie.js') }}" defer></script>
</head>

<body>

    <a class="skip" href="#conteudo">Ir para o conteúdo</a>

    {{-- Barra de anúncio --}}
    <div class="announcement">
        ♡ Feito com carinho, personalizado para você!
    </div>

    {{-- Cabeçalho --}}
    <header class="header">
        <div class="wrap nav">

            <a href="#inicio" aria-label="Ateliê Criativo — início">
                <img
                    class="logo"
                    src="{{ asset('images/brand/logo.webp') }}"
                    alt="Ateliê Criativo Personalizados"
                >
            </a>

            <button
                class="menu"
                aria-expanded="false"
                aria-controls="nav-links"
                type="button"
            >
                Menu ☰
            </button>

            <nav id="nav-links" aria-label="Navegação principal">

                <a href="#inicio">Início</a>

                <a href="#produtos">Produtos</a>

                <a href="#como-funciona">Como funciona</a>

                <a class="btn pink" href="#pedido">
                    Fazer meu pedido ♡
                </a>

            </nav>

        </div>
    </header>

    <main id="conteudo">

        {{-- Banner principal --}}
        <section id="inicio" class="hero">

            <div class="wrap hero-grid">

                <div>

                    <span class="eyebrow">
                        ✦ Criatividade em cada detalhe
                    </span>

                    <h1>
                        Pequenos detalhes,<br>
                        <em>grandes sentimentos.</em>
                    </h1>

                    <p>
                        Transforme suas ideias em presentes únicos,
                        feitos com carinho para celebrar momentos especiais.
                    </p>

                    <div class="actions">

                        <a class="btn blue" href="#produtos">
                            Explorar produtos →
                        </a>

                        <a class="btn pink" href="#pedido">
                            Fazer meu pedido
                        </a>

                    </div>

                </div>

                <div class="hero-art">

                    <img
                        src="{{ asset('images/products/hero.svg') }}"
                        alt="Ilustração de presentes, caneca e caderno em tons pastel"
                    >

                    <span class="art-note">
                        Feito especialmente para você ♡
                    </span>

                </div>

            </div>

        </section>

        {{-- Categorias dinâmicas --}}
        <section class="wrap categories" aria-label="Categorias">

            <h2>Escolha seu mimo favorito</h2>

            <div class="category-grid">

                @foreach ($categories as $category)

                    @php
                        $style = match ($category->slug) {
                            'papelaria' => ['rose', '✎'],
                            'presentes' => ['mint', '♡'],
                            'festas' => ['yellow', '✦'],
                            'especiais', 'kits' => ['sky', '♧'],
                            default => ['rose', '✦'],
                        };
                    @endphp

                    <a href="#produtos" data-filter="{{ $category->slug }}">

                        <span
                            class="bubble {{ $style[0] }}"
                            aria-hidden="true"
                        >
                            {{ $style[1] }}
                        </span>

                        {{ $category->name }}

                    </a>

                @endforeach

            </div>

        </section>

        {{-- Catálogo de produtos --}}
        <section id="produtos" class="catalog">

            <div class="wrap">

                <div class="section-head">

                    <div>

                        <span class="eyebrow">
                            Nossa vitrine
                        </span>

                        <h2>Nossos queridinhos</h2>

                        <p>
                            Encontre inspiração para seu próximo personalizado.
                        </p>

                    </div>

                    <button
                        type="button"
                        class="btn outline"
                        data-filter="all"
                    >
                        Ver todos
                    </button>

                </div>

                <div class="product-grid">

                    @foreach ($products as $product)

                        @php
                            $color = match ($product->category->slug) {
                                'papelaria' => 'mint',
                                'festas' => 'yellow',
                                'especiais', 'kits' => 'sky',
                                default => 'rose',
                            };

                            $available = $product->made_to_order
                                || $product->stock > 0;

                            $promo = $product->promotional_price !== null
                                && $product->price !== null
                                && $product->promotional_price < $product->price;
                        @endphp

                        <article
                            class="product"
                            data-category="{{ $product->category->slug }}"
                        >

                            <div class="product-img {{ $color }}">

                                @if ($product->image)

                                    <img
                                        src="{{ asset($product->image) }}"
                                        alt="{{ $product->name }}"
                                        loading="lazy"
                                    >

                                @else

                                    <span
                                        aria-hidden="true"
                                        style="font-size: 3rem"
                                    >
                                        ♡
                                    </span>

                                @endif

                                <span class="tag">

                                    {{ $product->made_to_order
                                        ? 'Sob encomenda'
                                        : ($available
                                            ? 'Disponível'
                                            : 'Indisponível') }}

                                </span>

                            </div>

                            <div class="product-body">

                                <h3>{{ $product->name }}</h3>

                                <p>{{ $product->description }}</p>

                                <span class="price">

                                    @if ($promo)

                                        <del>
                                            R$ {{ number_format(
                                                (float) $product->price,
                                                2,
                                                ',',
                                                '.'
                                            ) }}
                                        </del>

                                        R$ {{ number_format(
                                            (float) $product->promotional_price,
                                            2,
                                            ',',
                                            '.'
                                        ) }}

                                    @elseif ($product->price !== null)

                                        R$ {{ number_format(
                                            (float) $product->price,
                                            2,
                                            ',',
                                            '.'
                                        ) }}

                                    @else

                                        Sob consulta

                                    @endif

                                </span>

                                @if ($available)

                                    <a
                                        href="#pedido"
                                        class="btn soft"
                                        data-product="{{ $product->id }}"
                                    >
                                        Quero este ♡
                                    </a>

                                @else

                                    <span class="small">
                                        Produto indisponível no momento
                                    </span>

                                @endif

                            </div>

                        </article>

                    @endforeach

                </div>

                <p
                    id="catalog-empty"
                    class="catalog-note"
                    role="status"
                    @if ($products->isNotEmpty()) hidden @endif
                >
                    Nenhum produto disponível nesta categoria.
                </p>

                <p class="small catalog-note">
                    Valores e prazos de personalização sujeitos à confirmação.
                </p>

            </div>

        </section>

        {{-- Como funciona --}}
        <section id="como-funciona" class="how">

            <div class="wrap">

                <h2>Como funciona?</h2>

                <div class="steps">

                    <div>

                        <span>01</span>

                        <h3>Escolha seu mimo</h3>

                        <p>
                            Explore a vitrine e encontre sua inspiração.
                        </p>

                    </div>

                    <div>

                        <span>02</span>

                        <h3>Conte sua ideia</h3>

                        <p>
                            Informe o tema, as cores e os detalhes.
                        </p>

                    </div>

                    <div>

                        <span>03</span>

                        <h3>Combine seu pedido</h3>

                        <p>
                            Confirme o orçamento e os detalhes com o ateliê.
                        </p>

                    </div>

                </div>

            </div>

        </section>

        {{-- Formulário de pedidos --}}
        <section id="pedido" class="order">

            <div class="wrap order-grid">

                <div>

                    <span class="eyebrow">
                        Seu mimo começa aqui
                    </span>

                    <h2>
                        Vamos criar algo <em>especial?</em>
                    </h2>

                    <p>
                        Conte um pouquinho sobre o personalizado dos seus sonhos.
                    </p>

                    <div class="note">
                        ♡ Escolha o produto, a quantidade e os detalhes de personalização.
                    </div>

                </div>

                <form id="order-form" class="form">

                    <h3>Meu pedido especial</h3>

                    <p class="small">
                        Prévia do pedido — ainda não envia informações ao ateliê.
                    </p>

                    {{-- Nome --}}
                    <label for="nome">Nome</label>

                    <input
                        id="nome"
                        name="nome"
                        autocomplete="name"
                        required
                        maxlength="100"
                        placeholder="Seu nome"
                    >

                    {{-- WhatsApp --}}
                    <label for="telefone">WhatsApp</label>

                    <input
                        id="telefone"
                        name="telefone"
                        type="tel"
                        autocomplete="tel"
                        required
                        maxlength="25"
                        placeholder="(00) 00000-0000"
                    >

                    {{-- Produtos disponíveis --}}
                    <label for="produto">Produto desejado</label>

                    <select id="produto" name="produto" required>

                        <option value="">Selecione</option>

                        @foreach ($products as $product)

                            @if ($product->made_to_order || $product->stock > 0)

                                <option value="{{ $product->id }}">
                                    {{ $product->name }}
                                </option>

                            @endif

                        @endforeach

                        <option value="outro">
                            Outro produto
                        </option>

                    </select>

                    <div class="form-row">

                        {{-- Quantidade --}}
                        <div>

                            <label for="quantidade">Quantidade</label>

                            <input
                                id="quantidade"
                                name="quantidade"
                                type="number"
                                min="1"
                                max="10000"
                                value="1"
                                required
                            >

                        </div>

                        {{-- Data desejada --}}
                        <div>

                            <label for="data">Data desejada</label>

                            <input
                                id="data"
                                name="data"
                                type="date"
                            >

                        </div>

                    </div>

                    {{-- Personalização --}}
                    <label for="detalhes">
                        Detalhes da personalização
                    </label>

                    <textarea
                        id="detalhes"
                        name="detalhes"
                        rows="4"
                        maxlength="2000"
                        placeholder="Tema, cores, nomes e outras ideias..."
                    ></textarea>

                    <button class="btn pink" type="submit">
                        Preparar meu pedido ♡
                    </button>

                    {{-- Resumo do pedido --}}
                    <div id="result" hidden aria-live="polite">

                        <p>
                            Seu resumo está pronto.
                            Copie para compartilhar com o ateliê.
                        </p>

                        <textarea
                            id="summary"
                            rows="7"
                            readonly
                            aria-label="Resumo do pedido"
                        ></textarea>

                        <button
                            type="button"
                            id="copy"
                            class="btn outline"
                        >
                            Copiar resumo
                        </button>

                        <p id="copy-status" role="status"></p>

                    </div>

                    <p class="small">
                        Nesta versão, os dados ficam apenas nesta página
                        e não são enviados ao servidor.
                    </p>

                </form>

            </div>

        </section>

    </main>

    {{-- Rodapé --}}
    <footer>

        <div class="wrap footer-grid">

            <div>

                <strong>
                    Ateliê Criativo Personalizados
                </strong>

                <p>
                    Criatividade em cada detalhe.
                </p>

            </div>

            <nav aria-label="Rodapé">

                <a href="#produtos">
                    Produtos
                </a>

                <a href="#pedido">
                    Pedidos
                </a>

                <a href="#inicio">
                    Voltar ao início ↑
                </a>

                {{-- Acesso ao painel administrativo --}}
                <a
                    href="{{ route('filament.admin.pages.dashboard') }}"
                    class="admin-link"
                >
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        width="16"
                        height="16"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        aria-hidden="true"
                    >
                        <rect
                            x="3"
                            y="11"
                            width="18"
                            height="11"
                            rx="2"
                        />
                        <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                    </svg>

                    Área administrativa
                </a>

            </nav>

            <small>
                © {{ date('Y') }} Ateliê Criativo.
                Todos os direitos reservados.
            </small>

        </div>

    </footer>

</body>

</html>
