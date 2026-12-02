<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_homepage_shows_the_learning_sections(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Talleres')
            ->assertSee('Webinars')
            ->assertSee('Cursos')
            ->assertSee('Democracia, ciudadanía y participación');
    }

    public function test_workshop_and_course_filters_render_client_side_cards(): void
    {
        $response = $this->get('/?course_category=Gobierno%20y%20pol%C3%ADticas%20p%C3%BAblicas')
            ->assertOk()
            ->assertSee('data-filter-control="workshops"', false)
            ->assertSee('data-filter-list="workshops"', false)
            ->assertSee('data-filter-control="courses"', false)
            ->assertSee('data-filter-list="courses"', false)
            ->assertSee('Ética e integridad en la gestión pública')
            ->assertSee('Inteligencia artificial con enfoque ético')
            ->assertSee('Gobierno abierto: datos, transparencia y confianza');

        $this->assertSame(3, substr_count((string) $response->getContent(), 'data-filter-card="workshops"'));
        $this->assertSame(3, substr_count((string) $response->getContent(), 'data-filter-card="courses"'));
    }

    public function test_ai_course_card_uses_a_valid_thumbnail(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('photo-1677442136019-21780ecad995?auto=format&amp;fit=crop&amp;w=960&amp;q=85', false);
    }

    public function test_courses_show_membership_instead_of_prices(): void
    {
        $content = (string) $this->get('/')
            ->assertOk()
            ->getContent();

        $this->assertSame(3, substr_count($content, 'Con Membresía <strong>ID</strong>'));
        $this->assertStringNotContainsString('S/.', $content);
    }

    public function test_search_filters_the_examples_without_a_database(): void
    {
        $this->get('/?q=integridad')
            ->assertOk()
            ->assertSee('Ética e integridad en la gestión pública')
            ->assertDontSee('Puertos, geopolítica e integración regional');
    }

    public function test_webinars_show_seven_posters_and_youtube_share_links_create_thumbnails(): void
    {
        config([
            'learning.webinars.0.video_url' => 'https://youtu.be/dQw4w9WgXcQ',
            'learning.webinars.1.video_url' => 'https://www.youtube.com/watch?v=M7lc1UVf-VE',
        ]);

        $response = $this->get('/')
            ->assertOk()
            ->assertSee('data-video-id="dQw4w9WgXcQ"', false)
            ->assertSee('https://i.ytimg.com/vi/M7lc1UVf-VE/hqdefault.jpg', false);

        $this->assertSame(7, substr_count((string) $response->getContent(), 'class="webinar-poster"'));
        $this->assertStringNotContainsString('webinar-speaker', (string) $response->getContent());
        preg_match_all('/<article class="webinar-poster">(.*?)<\/article>/s', (string) $response->getContent(), $cards);
        $this->assertCount(7, $cards[0]);

        foreach (config('learning.webinars') as $index => $webinar) {
            $visibleText = html_entity_decode(strip_tags($cards[1][$index]), ENT_QUOTES | ENT_HTML5);
            $this->assertStringNotContainsString($webinar['title'], $visibleText);
            $this->assertStringNotContainsString($webinar['category'], $visibleText);
            $this->assertStringNotContainsString(' min', $visibleText);
        }

        $this->assertStringNotContainsString('WEBINAR REALIZADO', (string) $response->getContent());
    }

    public function test_webinar_without_a_link_keeps_an_empty_video_id_for_setup_guidance(): void
    {
        config(['learning.webinars.0.video_url' => '']);

        $this->get('/')
            ->assertOk()
            ->assertSee('class="webinar-play js-play-video"', false)
            ->assertSee('data-video-id=""', false)
            ->assertSee('class="webinar-thumbnail-placeholder"', false);
    }

    public function test_webinars_are_not_filtered_by_category_anymore(): void
    {
        $response = $this->get('/?webinar_category=not-a-category')
            ->assertOk()
            ->assertDontSee('Filtrar webinars por categoría');

        $this->assertSame(7, substr_count((string) $response->getContent(), 'class="webinar-poster"'));
    }

    public function test_header_uses_in_page_home_links_and_disables_unavailable_actions(): void
    {
        $response = $this->get('/')
            ->assertOk()
            ->assertSee('href="'.route('home').'#webinars"', false)
            ->assertSee('<a class="button button-outline button-small" href="#cursos">Cursos</a>', false)
            ->assertSee('<a class="button button-outline button-small" href="#talleres">Calendario</a>', false)
            ->assertSee('<a class="button button-outline button-small nav-webinars" href="'.route('home').'#webinars">Webinars</a>', false)
            ->assertSee('alt="Escudo de Escuela de Liderazgo"', false)
            ->assertSee('<button class="login-link" type="button" disabled', false)
            ->assertSee('<button class="button button-primary button-small" type="button" disabled', false);

        $content = (string) $response->getContent();

        $this->assertSame(2, substr_count($content, 'href="#inicio">Inicio</a>'));
        $this->assertSame(2, substr_count($content, '<button class="button button-outline button-small" type="button" disabled>Ser instructor</button>'));
    }
}
