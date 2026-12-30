// The page only talks to OUR backend.
function fight() {
  $('#fighters').empty();
  $('#result').text('Fighting…');
  $.getJSON('api/battle.php', { a: $('#a').val(), b: $('#b').val() })
    .done(function (data) {
      data.fighters.forEach(function (p) {
        $('#fighters').append($('<div class="col-6">').append(
          $('<img width="160">').attr({ src: p.image, alt: p.name }),
          $('<h3 class="h5">').text(p.name),
          $('<p>').text('Power: ' + p.power)
        ));
      });
      $('#result').text(data.result);
    })
    .fail(function (xhr) {
      $('#result').text(xhr.responseJSON ? xhr.responseJSON.error : 'The server did not answer.');
    });
}

const randomId = () => Math.floor(Math.random() * 151) + 1;

$(function () {
  $('#fight').on('click', fight);
  $('#random').on('click', function () {
    $('#a').val(randomId());
    $('#b').val(randomId());
    fight();
  });
  $.getJSON('api/health.php', h => $('#version').text(h.commit));
  fight();
});
