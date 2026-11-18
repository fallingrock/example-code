**free

ctl-opt dftactgrp(*no) bnddir('FLTARR');

/copy FLTARRPR

dcl-ds struct1_t qualified template;
  field1 char(10);
  field2 int(5);
end-ds;

dcl-ds inputStruct likeds(struct1_t) dim(100);
dcl-ds outputStruct likeds(struct1_t) dim(100);
dcl-s outputStructCount int(10);
dcl-s inputStructLen int(10) inz(*zero);
dcl-s cnt int(10);

inititalize();

// Filter the contents of the inputStruct array and copy entries that are qualified by the arrayPopulateFilter
// procedure into the outputStruct array.
// The number of entries copied will be returned and assigned to outputStructCount
outputStructCount = filterArray(%addr(inputStruct)
                             :inputStructLen
                             :%size(inputStruct)
                             :%addr(outputStruct)
                             :%paddr(arrayPopulateFilter)
                             );

for cnt = 1 to outputStructCount;
  dsply ('outputStruct(' + %trim(%char(cnt)) + ') = ' + outputStruct(cnt).field1);
endfor;

// Count the contents of the inputStruct array that are qualified by the arrayPopulateFilter.
// The number of entries that qualify will be returned and assigned to outputStructCount
outputStructCount = countArray(%addr(inputStruct)
                             :inputStructLen
                             :%size(inputStruct)
                             :%paddr(arrayCountFilter)
                             );

dsply ('array count: length = ' + %char(outputStructCount));

*inlr = *on;

//
// Example of a array filter.
// It takes a pointer to the specific array entry and will return an indicator
// Handling the array entry is entirely up to the logic in the procedure.
//
// In this case, it's checking the value of 'field1' in the struct1_t data structure.
// If field1 is greater than 'E', the filter returns true. Otherwise false.
//
dcl-proc arrayPopulateFilter;
  dcl-pi *n ind;
    pStructAddr pointer value;
  end-pi;

  dcl-ds struct likeds(struct1_t) based(pStructAddr);

  return (struct.field1 > 'E');
end-proc;

//
// Another example of a array filter.
// In this case, it's checking the value of 'field2' in the struct1_t data structure.
// If field1 is less than 90, the filter returns true. Otherwise false.
//
dcl-proc arrayCountFilter;
  dcl-pi *n ind;
    pStructAddr pointer value;
  end-pi;

  dcl-ds struct likeds(struct1_t) based(pStructAddr);

  return (struct.field2 < 90);
end-proc;

dcl-proc inititalize;

  inputStructLen += 1;
  inputStruct(inputStructLen).field1 = 'A';
  inputStruct(inputStructLen).field2 = 10;
  inputStructLen += 1;
  inputStruct(inputStructLen).field1 = 'B';
  inputStruct(inputStructLen).field2 = 20;
  inputStructLen += 1;
  inputStruct(inputStructLen).field1 = 'C';
  inputStruct(inputStructLen).field2 = 30;
  inputStructLen += 1;
  inputStruct(inputStructLen).field1 = 'D';
  inputStruct(inputStructLen).field2 = 40;
  inputStructLen += 1;
  inputStruct(inputStructLen).field1 = 'E';
  inputStruct(inputStructLen).field2 = 50;
  inputStructLen += 1;
  inputStruct(inputStructLen).field1 = 'F';
  inputStruct(inputStructLen).field2 = 60;
  inputStructLen += 1;
  inputStruct(inputStructLen).field1 = 'G';
  inputStruct(inputStructLen).field2 = 70;
  inputStructLen += 1;
  inputStruct(inputStructLen).field1 = 'H';
  inputStruct(inputStructLen).field2 = 80;
  inputStructLen += 1;
  inputStruct(inputStructLen).field1 = 'I';
  inputStruct(inputStructLen).field2 = 90;
  inputStructLen += 1;
  inputStruct(inputStructLen).field1 = 'J';
  inputStruct(inputStructLen).field2 = 100;
  inputStructLen += 1;
  inputStruct(inputStructLen).field1 = 'K';
  inputStruct(inputStructLen).field2 = 110;

end-proc;
