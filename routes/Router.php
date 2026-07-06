<?php

class Router
{
    private $routes = [];

    public function add($method, $route, $action)
    {
        $this->routes[] = [
            "method" => strtoupper($method),
            "route"  => $route,
            "action" => $action
        ];
    }

    public function dispatch($method, $path)
    {
        $method = strtoupper($method);

        foreach ($this->routes as $route) {

            $pattern = preg_replace('/\{id\}/', '([^/]+)', $route["route"]);
            $pattern = '#^' . $pattern . '$#';

            if (
                $route["method"] === $method &&
                preg_match($pattern, $path, $matches)
            ) {

                array_shift($matches);

                $controllerClass = $route["action"][0];
                $methodName = $route["action"][1];

                $controller = new $controllerClass();

                switch ($method) {

                    case "GET":
                    case "DELETE":
                        call_user_func_array([$controller, $methodName], $matches);
                        break;

                    case "POST":
                        $data = $_POST;
                        call_user_func_array([$controller, $methodName], [$data]);
                        break;

                    case "PUT":
                        parse_str(file_get_contents("php://input"), $data);

                        if (!empty($matches)) {
                            call_user_func_array(
                                [$controller, $methodName],
                                array_merge($matches, [$data])
                            );
                        } else {
                            call_user_func_array([$controller, $methodName], [$data]);
                        }
                        break;

                    default:
                        http_response_code(405);
                        echo json_encode([
                            "status" => false,
                            "message" => "Method Not Allowed"
                        ]);
                        return;
                }

                return;
            }
        }

        http_response_code(404);

        echo json_encode([
            "status" => false,
            "message" => "Route Not Found"
        ]);
    }
}