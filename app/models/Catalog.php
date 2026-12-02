<?php

declare(strict_types=1);

namespace App\Models;

class Catalog
{
    public const CATEGORIES = [
        'cafe' => 'Café da manhã', 'almoco' => 'Almoço', 'jantar' => 'Jantar',
        'lanches' => 'Lanches', 'sobremesas' => 'Sobremesas',
    ];

    public static function recipes(): array
    {
        return [
            'bowl-de-frutas' => [
                'Bowl de frutas e iogurte', 'cafe', 10, 1, 'img/receitas/hero.jpg',
                ['1 pote de iogurte natural (170 g)', '1 banana pequena', '½ mamão papaia', '2 colheres (sopa) de aveia', 'Canela a gosto'],
                ['Coloque o iogurte em uma tigela.', 'Pique a banana e o mamão e distribua sobre o iogurte.', 'Finalize com aveia e canela.'],
            ],
            'prato-colorido' => [
                'Prato colorido do dia', 'almoco', 25, 2, 'img/receitas/plate.jpg',
                ['1 xícara de arroz cozido', '2 filés de frango', '1 cenoura', '1 xícara de brócolis', '1 colher (sopa) de azeite', 'Limão, alho e sal a gosto'],
                ['Tempere o frango com limão, alho e sal.', 'Cozinhe os legumes no vapor até ficarem macios.', 'Grelhe o frango dos dois lados até ficar completamente cozido e sirva com o arroz e os legumes.'],
            ],
            'salada-crocante' => [
                'Salada crocante de grão-de-bico', 'jantar', 15, 2, 'img/receitas/salad.jpg',
                ['1½ xícara de grão-de-bico cozido', '4 folhas de alface', '1 tomate', '1 cenoura', '1 limão', 'Azeite e sal a gosto'],
                ['Lave os vegetais. Pique a alface e o tomate e rale a cenoura.', 'Misture com o grão-de-bico escorrido.', 'Tempere com limão, azeite e sal na hora de servir.'],
            ],
            'aveia-cremosa' => [
                'Aveia cremosa com frutas', 'cafe', 12, 1, 'img/receitas/bowl.jpg',
                ['3 colheres (sopa) de aveia', '200 ml de leite', '1 maçã pequena', 'Canela a gosto'],
                ['Leve a aveia e o leite ao fogo baixo, mexendo até engrossar.', 'Corte a maçã em cubos.', 'Sirva o mingau com a maçã e canela.'],
            ],
            'frutas-frescas' => [
                'Lanche de frutas frescas', 'lanches', 10, 2, 'img/receitas/fruit.jpg',
                ['1 maçã', '1 banana', '1 fatia de mamão', 'Suco de 1 laranja', '2 colheres (sopa) de castanhas picadas, opcionais'],
                ['Lave a maçã, descasque a banana e retire a casca do mamão.', 'Corte as frutas e misture com o suco da laranja.', 'Divida em duas tigelas e acrescente as castanhas, se quiser.'],
            ],
            'legumes-assados' => [
                'Tigela de legumes assados', 'jantar', 35, 2, 'img/receitas/shop.jpg',
                ['1 cenoura', '1 abobrinha', '2 batatas', '1 colher (sopa) de azeite', 'Orégano, limão e sal a gosto'],
                ['Aqueça o forno a 220 °C e corte os legumes em pedaços semelhantes.', 'Misture com azeite, orégano e sal. Espalhe em uma assadeira.', 'Asse por cerca de 25 minutos, virando na metade. Finalize com limão.'],
            ],
            'arroz-feijao-abobora' => [
                'Arroz e feijão com abóbora', 'almoco', 30, 2, 'img/receitas/plate2.jpg',
                ['1 xícara de arroz cozido', '1½ xícara de feijão cozido', '2 xícaras de abóbora em cubos', '½ cebola', '1 dente de alho', 'Azeite, sal e cheiro-verde'],
                ['Refogue a cebola e o alho picados em azeite.', 'Acrescente a abóbora e um pouco de água. Tampe e cozinhe até amaciar.', 'Aqueça o arroz e o feijão e sirva com a abóbora e o cheiro-verde.'],
            ],
            'pasta-de-grao-de-bico' => [
                'Pasta de grão-de-bico com cenoura', 'lanches', 15, 4, 'img/receitas/salad.jpg',
                ['1 xícara de grão-de-bico cozido', '2 cenouras', 'Suco de ½ limão', '1 colher (sopa) de azeite', 'Sal e cominho a gosto'],
                ['Bata o grão-de-bico com limão, azeite e temperos. Adicione água aos poucos para ajustar a textura.', 'Lave, descasque e corte as cenouras em palitos.', 'Sirva os palitos com a pasta.'],
            ],
            'banana-assada' => [
                'Banana assada com aveia e canela', 'sobremesas', 20, 2, 'img/receitas/bowl.jpg',
                ['2 bananas maduras', '2 colheres (sopa) de aveia', 'Canela a gosto', '2 colheres (sopa) de iogurte natural, opcionais'],
                ['Preaqueça o forno a 200 °C.', 'Corte as bananas ao meio no sentido do comprimento, coloque em um refratário e polvilhe com aveia e canela.', 'Asse por cerca de 12 minutos e sirva com o iogurte, se quiser.'],
            ],
            'laranja-com-coco' => [
                'Laranja com coco e canela', 'sobremesas', 10, 2, 'img/receitas/citrus.jpg',
                ['2 laranjas', '2 colheres (sopa) de coco em flocos sem açúcar', 'Canela a gosto'],
                ['Descasque as laranjas e corte em rodelas.', 'Toste o coco em fogo baixo por 1 a 2 minutos, mexendo, até dourar.', 'Distribua as rodelas em pratos e finalize com coco e canela.'],
            ],
        ];
    }

    public static function articles(): array
    {
        return [
            'conteudo-01' => ['Como montar um prato equilibrado', 'img/01-prato-equilibrado.png'],
            'conteudo-02' => ['Por que comer de 3 em 3 horas não é regra', 'img/02-rotina-refeicoes.png'],
            'conteudo-03' => ['Entendendo o IMC', 'img/03-imc.png'],
            'conteudo-04' => ['Hidrate-se antes de sentir sede', 'img/04-hidratacao.png'],
            'conteudo-05' => ['Planeje as compras da semana', 'img/05-compras-semana.png'],
            'conteudo-06' => ['Leia o rótulo dos alimentos', 'img/06-rotulo-alimentos_v2.png'],
        ];
    }

    public static function items(string $type): array
    {
        return match ($type) {
            'receita' => self::recipes(),
            'artigo' => self::articles(),
            default => [],
        };
    }

    public static function path(string $type, string $key): string
    {
        return $type === 'receita' ? 'receitas/ver/' . $key : 'conteudos#' . $key;
    }

    public static function search(string $value): string
    {
        return strtr(mb_strtolower($value, 'UTF-8'), [
            'á' => 'a', 'à' => 'a', 'â' => 'a', 'ã' => 'a', 'ä' => 'a',
            'é' => 'e', 'ê' => 'e', 'è' => 'e', 'ë' => 'e', 'í' => 'i', 'ì' => 'i',
            'ó' => 'o', 'ô' => 'o', 'õ' => 'o', 'ò' => 'o', 'ö' => 'o',
            'ú' => 'u', 'ù' => 'u', 'ü' => 'u', 'ç' => 'c',
        ]);
    }
}
