class Contatto{
  final int id;
  final String cognome;
  final String nome;
  final String telefono;

  Contatto(
    {
      required this.id,
      required this.cognome,
      required this.nome,
      required this.telefono
    }
  );

  factory Contatto.fromJson(Map<String, dynamic> jsonMap){
    return Contatto(
      id: int.parse(jsonMap['id'].toString()),
      cognome: jsonMap['cognome'],
      nome: jsonMap['nome'],
      telefono: jsonMap['telefono'] ?? '',
    );
  }

  Map<String, dynamic> toMap() {
    return {
      'id': id,
      'cognome': cognome,
      'nome': nome,
      'telefono': telefono,
    };
  }
} 