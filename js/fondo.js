(() => {
  // Seleccionamos el canvas
  const canvas = document.getElementById("shader");
  const gl = canvas.getContext("webgl");

  if (!gl) {
    console.error("WebGL no soportado por este navegador");
    return;
  }

  // Ajustamos el tamaño del canvas
  const resizeCanvas = () => {
    canvas.width = window.innerWidth;
    canvas.height = window.innerHeight;
    gl.viewport(0, 0, canvas.width, canvas.height);
  };
  window.addEventListener("resize", resizeCanvas);
  resizeCanvas();

  // --- Vertex Shader ---
  const vertexSource = `
    attribute vec2 a_position;
    void main() {
      gl_Position = vec4(a_position, 0.0, 1.0);
    }
  `;

  // --- Fragment Shader (efecto de energía / plasma suave) ---
  const fragmentSource = `
    precision mediump float;
    uniform vec2 u_resolution;
    uniform float u_time;

    void main() {
      vec2 st = gl_FragCoord.xy / u_resolution;
      vec2 pos = st - 0.5;
      float len = length(pos);
      float wave = sin(len * 20.0 - u_time * 2.0);
      float color = smoothstep(0.4, 0.0, len + wave * 0.05);
      vec3 col = vec3(0.1 + 0.4 * sin(u_time * 0.3),
                      0.3 + 0.6 * cos(u_time * 0.2),
                      0.6 + 0.4 * sin(u_time * 0.5));
      gl_FragColor = vec4(col * color, 1.0);
    }
  `;

  // --- Funciones utilitarias ---
  function compileShader(type, source) {
    const shader = gl.createShader(type);
    gl.shaderSource(shader, source);
    gl.compileShader(shader);
    if (!gl.getShaderParameter(shader, gl.COMPILE_STATUS)) {
      console.error("Error al compilar shader:", gl.getShaderInfoLog(shader));
    }
    return shader;
  }

  const vertexShader = compileShader(gl.VERTEX_SHADER, vertexSource);
  const fragmentShader = compileShader(gl.FRAGMENT_SHADER, fragmentSource);

  // Crear y enlazar programa
  const program = gl.createProgram();
  gl.attachShader(program, vertexShader);
  gl.attachShader(program, fragmentShader);
  gl.linkProgram(program);
  gl.useProgram(program);

  // Cuadrado de pantalla completa
  const vertices = new Float32Array([-1, -1, 1, -1, -1, 1, 1, 1]);
  const buffer = gl.createBuffer();
  gl.bindBuffer(gl.ARRAY_BUFFER, buffer);
  gl.bufferData(gl.ARRAY_BUFFER, vertices, gl.STATIC_DRAW);

  const aPos = gl.getAttribLocation(program, "a_position");
  gl.enableVertexAttribArray(aPos);
  gl.vertexAttribPointer(aPos, 2, gl.FLOAT, false, 0, 0);

  // Uniforms
  const uResolution = gl.getUniformLocation(program, "u_resolution");
  const uTime = gl.getUniformLocation(program, "u_time");

  // --- Bucle de dibujo ---
  function render(time) {
    gl.uniform2f(uResolution, canvas.width, canvas.height);
    gl.uniform1f(uTime, time * 0.001);
    gl.drawArrays(gl.TRIANGLE_STRIP, 0, 4);
    requestAnimationFrame(render);
  }

  render(0);
})();
