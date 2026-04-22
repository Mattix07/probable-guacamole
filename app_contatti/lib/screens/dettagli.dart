import 'package:flutter/material.dart';
import '../models/contatto.dart';

class DettagliScreen extends StatefulWidget{
  final Contatto? contatto;
  const DettagliScreen({this.contatto, super.key});
  @override
  State<DettagliScreen> createState() => _DettagliScreenState();
}

class _DettagliScreenState extends State<DettagliScreen>{
  final _formKey = GlobalKey<FormState>();

  @override
  Widget build(BuildContext context){
    //Nuovo contatto
    var titolo = "Nuovo contatto";
    var id = 0;
    var cognome = "";
    var nome = "";
    var telefono = "";
    if(widget.contatto != null){
      titolo = "Modifica contatto";
      id = widget.contatto!.id;
      cognome = widget.contatto!.cognome;
      nome = widget.contatto!.nome;
      telefono = widget.contatto!.telefono;
    }

    return Scaffold(
      appBar: AppBar(
        title: Text(titolo),
        actions: [
          IconButton(
              onPressed: (){
                if(_formKey.currentState!.validate()){
                  final contatto = Contatto(
                      id: id,
                      cognome: cognome.trim(),
                      nome: nome.trim(),
                      telefono: telefono.trim());
                  Navigator.of(context).pop(contatto);
                }
              },
              icon: Icon(Icons.save))
        ],
      ),
      body: Form(
        key: _formKey,
        child: Padding(
          padding: const EdgeInsets.symmetric(horizontal: 16),
          child: Column(
            children: [
              TextFormField(
                initialValue: cognome,
                decoration: InputDecoration(labelText: 'Cognome'),
                onChanged: (value) {
                  cognome = value;
                },
                validator: (value) {
                  if (value == null || value.isEmpty) {
                    return 'Inserire il cognome';
                  }
                  return null;
                },
              ),
              TextFormField(
                initialValue: nome,
                decoration: InputDecoration(labelText: 'Nome'),
                onChanged: (value) {
                  nome = value;
                },
                validator: (value) {
                  if (value == null || value.isEmpty) {
                    return 'Inserire il nome';
                  }
                  return null;
                },
              ),
              TextFormField(
                initialValue: telefono,
                decoration: InputDecoration(labelText: 'Telefono'),
                onChanged: (value) {
                  telefono = value;
                },
                validator: (value) {
                  if (value == null || value.isEmpty) {
                    return 'Inserire il telefono';
                  }
                  return null;
                },
              )
            ],
          ),
        ),
      ),
    );
  }
}