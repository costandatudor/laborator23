<?php

namespace App\Controllers;

use App\Models\Course;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

class CourseController extends Controller
{
    /**
     * Afișare listă curse
     */
    public function index(Request $request, Response $response)
    {
        $courses = Course::all();
        $html = $this->view('courses/index.view.php', [
            'courses' => $courses
        ]);
        $response->getBody()->write($html);
        return $response;
    }

    /**
     * Afișare formular criere cursă nouă
     */
    public function create(Request $request, Response $response)
    {
        $html = $this->view('courses/create.view.php');
        $response->getBody()->write($html);
        return $response;
    }

    /**
     * Salvare cursă nouă în baza de date
     */
    public function store(Request $request, Response $response)
    {
        $data = $_POST;
        $errors = [];
        $old_data = $data;

        // Validări
        if (empty($data['name'])) {
            $errors['name'] = 'Denumirea cursei este obligatorie';
        }
        if (empty($data['start_point'])) {
            $errors['start_point'] = 'Punctul de plecare este obligatoriu';
        }
        if (empty($data['end_point'])) {
            $errors['end_point'] = 'Punctul de sosire este obligatoriu';
        }
        if (empty($data['departure_time'])) {
            $errors['departure_time'] = 'Ora plecării este obligatorie';
        }
        if (empty($data['price'])) {
            $errors['price'] = 'Prețul este obligatoriu';
        } elseif (!is_numeric($data['price']) || floatval($data['price']) <= 0) {
            $errors['price'] = 'Prețul trebuie să fie numeric și pozitiv';
        }

        // Validare ore
        if (!empty($data['departure_time']) && !$this->isValidTime($data['departure_time'])) {
            $errors['departure_time'] = 'Format oră invalid (HH:MM)';
        }
        if (!empty($data['arrival_time']) && !$this->isValidTime($data['arrival_time'])) {
            $errors['arrival_time'] = 'Format oră invalid (HH:MM)';
        }

        // Validare ora sosirii > ora plecării
        if (!empty($data['departure_time']) && !empty($data['arrival_time'])) {
            if ($data['arrival_time'] <= $data['departure_time']) {
                $errors['arrival_time'] = 'Ora sosirii trebuie să fie ulterior orei plecării';
            }
        }

        // Dacă sunt erori, reafișează formularul
        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            $_SESSION['old_data'] = $old_data;
            
            return $response
                ->withStatus(302)
                ->withHeader('Location', '/courses/create');
        }

        // Salvare
        Course::create($data);

        $_SESSION['message'] = 'Cursă creată cu succes!';
        $_SESSION['message_type'] = 'success';

        return $response
            ->withStatus(302)
            ->withHeader('Location', '/courses');
    }

    /**
     * Afișare detalii cursă
     */
    public function show(Request $request, Response $response, array $args)
    {
        $id = $args['id'];
        $course = Course::find($id);

        if (!$course) {
            $_SESSION['message'] = 'Cursă nu a fost găsită';
            $_SESSION['message_type'] = 'danger';
            
            return $response
                ->withStatus(302)
                ->withHeader('Location', '/courses');
        }

        $html = $this->view('courses/show.view.php', [
            'course' => $course
        ]);
        $response->getBody()->write($html);
        return $response;
    }

    /**
     * Afișare formular editare
     */
    public function edit(Request $request, Response $response, array $args)
    {
        $id = $args['id'];
        $course = Course::find($id);

        if (!$course) {
            $_SESSION['message'] = 'Cursă nu a fost găsită';
            $_SESSION['message_type'] = 'danger';
            
            return $response
                ->withStatus(302)
                ->withHeader('Location', '/courses');
        }

        $html = $this->view('courses/edit.view.php', [
            'course' => $course
        ]);
        $response->getBody()->write($html);
        return $response;
    }

    /**
     * Salvare modificări cursă
     */
    public function update(Request $request, Response $response, array $args)
    {
        $id = $args['id'];
        $course = Course::find($id);

        if (!$course) {
            $_SESSION['message'] = 'Cursă nu a fost găsită';
            $_SESSION['message_type'] = 'danger';
            
            return $response
                ->withStatus(302)
                ->withHeader('Location', '/courses');
        }

        $data = $_POST;
        $old_data = $data;
        $errors = [];

        // Validări
        if (empty($data['name'])) {
            $errors['name'] = 'Denumirea cursei este obligatorie';
        }
        if (empty($data['start_point'])) {
            $errors['start_point'] = 'Punctul de plecare este obligatoriu';
        }
        if (empty($data['end_point'])) {
            $errors['end_point'] = 'Punctul de sosire este obligatoriu';
        }
        if (empty($data['departure_time'])) {
            $errors['departure_time'] = 'Ora plecării este obligatorie';
        }
        if (empty($data['price'])) {
            $errors['price'] = 'Prețul este obligatoriu';
        } elseif (!is_numeric($data['price']) || floatval($data['price']) <= 0) {
            $errors['price'] = 'Prețul trebuie să fie numeric și pozitiv';
        }

        // Validare ore
        if (!empty($data['departure_time']) && !$this->isValidTime($data['departure_time'])) {
            $errors['departure_time'] = 'Format oră invalid (HH:MM)';
        }
        if (!empty($data['arrival_time']) && !$this->isValidTime($data['arrival_time'])) {
            $errors['arrival_time'] = 'Format oră invalid (HH:MM)';
        }

        // Validare ora sosirii > ora plecării
        if (!empty($data['departure_time']) && !empty($data['arrival_time'])) {
            if ($data['arrival_time'] <= $data['departure_time']) {
                $errors['arrival_time'] = 'Ora sosirii trebuie să fie ulterior orei plecării';
            }
        }

        // Dacă sunt erori, reafișează formularul
        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            $_SESSION['old_data'] = $old_data;
            
            return $response
                ->withStatus(302)
                ->withHeader('Location', '/courses/' . $id . '/edit');
        }

        $course->update($data);

        $_SESSION['message'] = 'Cursă actualizată cu succes!';
        $_SESSION['message_type'] = 'success';

        return $response
            ->withStatus(302)
            ->withHeader('Location', '/courses/' . $id);
    }

    /**
     * Ștergere cursă
     */
    public function destroy(Request $request, Response $response, array $args)
    {
        $id = $args['id'];
        $course = Course::find($id);

        if ($course) {
            $course->delete();
            $_SESSION['message'] = 'Cursă ștearsă cu succes!';
            $_SESSION['message_type'] = 'success';
        }

        return $response
            ->withStatus(302)
            ->withHeader('Location', '/courses');
    }

    /**
     * Validare format oră (HH:MM)
     */
    private function isValidTime($time)
    {
        return preg_match('/^([0-1][0-9]|2[0-3]):[0-5][0-9]$/', $time) === 1;
    }
}
