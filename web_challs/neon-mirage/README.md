# Neon Mirage — Constructor-Chain XSS

A PHP/Apache XSS challenge. The application blocks obvious payload strings but passes an accepted expression to string-evaluating `setTimeout`. The intended solve reaches the `Function` constructor through an array constructor chain.

- Player files: [hand_out](./hand_out/)
- Maintainer writeup and solve payload: [for_auther](./for_auther/)

Build the `hand_out` Docker image and expose container port 80 to a local host port.

